<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\OfwRfaSubmission;
use App\Models\PortalNotification;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OfwController extends Controller
{
    private const RFA_CASE_OPTIONS = [
        'legal' => 'Legal Assistance',
        'medical' => 'Medical Assistance',
        'repatriation' => 'Repatriation',
        'rescue' => 'Rescue / Evacuation',
        'welfare' => 'Welfare Assistance for Senior OFW Returnees',
        'compassionate' => 'Compassionate Visit',
        'shipment' => 'Shipment of Human Remains / Cremains',
        'food' => 'Food Assistance',
        'transportation' => 'Transportation Assistance',
        'shelter' => 'Temporary Shelter',
        'others' => 'Others',
    ];

    public function dashboard(Request $request): View
    {
        $ofwUser = $request->user()->loadMissing('profile');
        $profile = $ofwUser->profile;

        $profileSummary = [
            'name' => $profile?->resume_name ?: $ofwUser->name,
            'email' => $profile?->resume_email ?: $ofwUser->email,
            'phone' => $profile?->phone,
            'address' => $profile?->address,
        ];

        $requestStats = [
            'open' => 0,
            'under_review' => 0,
            'resolved' => 0,
        ];

        $submittedRequests = collect();

        return view('ofw.dashboard', compact('ofwUser', 'profileSummary', 'requestStats', 'submittedRequests'));
    }

    public function owwaRequest(): View
    {
        return view('ofw.owwa-request');
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        $personalInformation = $user->profile?->personal_information ?? [];
        $ofwProfile = (object) array_merge([
            'first_name' => '',
            'middle_name' => '',
            'last_name' => '',
            'suffix' => '',
            'birthdate' => null,
            'sex' => '',
            'civil_status' => '',
            'religion' => '',
            'contact_number' => '',
            'email' => $user->email,
            'passport_number' => '',
            'facebook_name' => '',
            'address_philippines' => '',
            'address_abroad' => '',
            'employer_name' => '',
            'jobsite_country' => '',
            'monthly_salary' => '',
            'local_agency' => '',
            'foreign_agency' => '',
        ], $personalInformation['ofw_profile'] ?? []);

        if ($ofwProfile->birthdate) {
            $ofwProfile->birthdate = Carbon::parse($ofwProfile->birthdate);
        }

        return view('ofw.profile', compact('ofwProfile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['nullable', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'birthdate' => ['nullable', 'date'],
            'sex' => ['nullable', 'in:male,female'],
            'civil_status' => ['nullable', 'in:single,married,widow,separated,soloparent'],
            'religion' => ['nullable', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'passport_number' => ['nullable', 'string', 'max:100'],
            'facebook_name' => ['nullable', 'string', 'max:255'],
            'address_philippines' => ['nullable', 'string', 'max:1000'],
            'address_abroad' => ['nullable', 'string', 'max:1000'],
            'employer_name' => ['nullable', 'string', 'max:255'],
            'jobsite_country' => ['nullable', 'string', 'max:255'],
            'monthly_salary' => ['nullable', 'string', 'max:100'],
            'local_agency' => ['nullable', 'string', 'max:255'],
            'foreign_agency' => ['nullable', 'string', 'max:255'],
        ]);

        $profile = $request->user()->profile()->firstOrNew();
        $personalInformation = $profile->personal_information ?? [];
        $personalInformation['ofw_profile'] = $validated;
        $profile->personal_information = $personalInformation;

        $fullName = collect([
            $validated['first_name'] ?? null,
            $validated['middle_name'] ?? null,
            $validated['last_name'] ?? null,
            $validated['suffix'] ?? null,
        ])->filter()->implode(' ');

        $profile->fill([
            'resume_name' => $fullName ?: $profile->resume_name,
            'resume_email' => $validated['email'] ?? $profile->resume_email,
            'phone' => $validated['contact_number'] ?? $profile->phone,
            'address' => $validated['address_philippines'] ?? $profile->address,
        ])->save();

        return redirect()
            ->route('ofw.profile')
            ->with('success', 'Your profile has been updated.');
    }

    public function acceptedRequests(): View
    {
        return view('ofw.placeholder', [
            'pageTitle' => 'Accepted Requests',
            'heading' => 'Accepted Requests',
            'message' => 'This section will show OFW requests that have been accepted for processing.',
        ]);
    }

    public function submittedRequests(Request $request): View
    {
        $submittedRequests = OfwRfaSubmission::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('ofw.submitted-request', compact('submittedRequests'));
    }

    public function dmwBuilder(): View
    {
        return view('ofw.dmw-simple');
    }

    public function rfaForm(): View
    {
        return view('ofw.rfa-form', [
            'caseOptions' => self::RFA_CASE_OPTIONS,
        ]);
    }

    public function submitRfa(Request $request): RedirectResponse
    {
        $validated = $this->validateRfaRequest($request);
        $user = $request->user();
        $documents = [];

        foreach (['contract', 'passport'] as $field) {
            if ($request->hasFile($field)) {
                $documents[$field] = $request->file($field)->store('ofw-rfa/'.$user->id, 'local');
            }
        }

        $formData = collect($validated)->except(['contract', 'passport'])->all();
        $submission = OfwRfaSubmission::query()->create([
            'user_id' => $user->id,
            'e_cares_ticket_number' => $validated['e_cares_ticket_number'] ?? null,
            'status' => 'submitted',
            'form_data' => $formData,
            'documents' => $documents,
        ]);

        $adminIds = User::query()->where('role', 'admin')->pluck('id');
        if ($adminIds->isNotEmpty()) {
            $portalNotification = PortalNotification::query()->create([
                'title' => 'New OFW RFA Submission',
                'message' => sprintf(
                    '%s submitted an OWWA Request for Assistance%s. Review it in OFW RFA Submissions.',
                    $user->name,
                    $submission->e_cares_ticket_number ? ' (Ticket '.$submission->e_cares_ticket_number.')' : ''
                ),
                'created_by' => $user->id,
            ]);

            UserNotification::query()->insert($adminIds->map(fn ($adminId) => [
                'user_id' => $adminId,
                'portal_notification_id' => $portalNotification->id,
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ])->all());
        }

        return redirect()
            ->route('ofw.submitted-requests')
            ->with('success', 'Your RFA has been submitted to the admin for review.');
    }

    private function validateRfaRequest(Request $request): array
    {
        return $request->validate([
            'e_cares_ticket_number' => ['nullable', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'nature_of_case' => ['nullable', 'array'],
            'nature_of_case.*' => ['string', 'max:50'],
            'nature_of_case_other' => ['nullable', 'string', 'max:255'],
            'ofw_first' => ['nullable', 'string', 'max:255'],
            'ofw_middle' => ['nullable', 'string', 'max:255'],
            'ofw_last' => ['nullable', 'string', 'max:255'],
            'contact_no' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:255'],
            'sex' => ['nullable', 'string', 'max:100'],
            'birthdate' => ['nullable', 'string', 'max:100'],
            'age' => ['nullable', 'string', 'max:50'],
            'civil_status' => ['nullable', 'string', 'max:100'],
            'facebook_name' => ['nullable', 'string', 'max:255'],
            'highest_education' => ['nullable', 'string', 'max:255'],
            'religion' => ['nullable', 'string', 'max:255'],
            'children_count' => ['nullable', 'string', 'max:50'],
            'employer_name' => ['nullable', 'string', 'max:255'],
            'jobsite' => ['nullable', 'string', 'max:255'],
            'tel_fax' => ['nullable', 'string', 'max:100'],
            'monthly_salary' => ['nullable', 'string', 'max:100'],
            'foreign_recruitment_agency' => ['nullable', 'string', 'max:255'],
            'agency_address_tel' => ['nullable', 'string', 'max:255'],
            'local_agency' => ['nullable', 'string', 'max:255'],
            'latest_departure' => ['nullable', 'string', 'max:100'],
            'previous_employment_country' => ['nullable', 'string', 'max:255'],
            'death_date' => ['nullable', 'string', 'max:100'],
            'death_cause' => ['nullable', 'string', 'max:255'],
            'death_place' => ['nullable', 'string', 'max:255'],
            'facts_of_case' => ['nullable', 'string'],
            'requesting_party' => ['nullable', 'string', 'max:255'],
            'relationship_to_ofw' => ['nullable', 'string', 'max:255'],
            'complete_address' => ['nullable', 'string', 'max:255'],
            'phone_email' => ['nullable', 'string', 'max:255'],
            'contract' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'passport' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);
    }

    public function downloadRfa(Request $request)
    {
        $validated = $this->validateRfaRequest($request);

        $data = array_merge($validated, [
            'nature_of_case' => $request->input('nature_of_case', []),
            'owwa_logo' => public_path('images/logo.png'),
            'contract_name' => $request->file('contract')?->getClientOriginalName(),
            'passport_name' => $request->file('passport')?->getClientOriginalName(),
            'generated_at' => now('Asia/Manila'),
            'case_labels' => collect($request->input('nature_of_case', []))
                ->map(fn ($case) => self::RFA_CASE_OPTIONS[$case] ?? ucfirst(str_replace('_', ' ', $case)))
                ->values()
                ->all(),
        ]);

        $pdf = Pdf::loadView('ofw.rfa-form-pdf', $data)->setPaper('a4');

        return $pdf->download('owwa-rfa-form.pdf');
    }

    public function downloadDmw(Request $request)
    {
        return back()->with('error', 'OFW DMW download is not configured yet.');
    }
}
