<?php

namespace App\Http\Controllers;

use App\Models\AssociationRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssociationController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user()->loadMissing('profile');
        $registrations = AssociationRegistration::where('user_id', $user->id);
        $profile = $user->profile;

        $profileSummary = [
            'name' => $profile?->company_name ?? $profile?->business_name ?? $user->name,
            'email' => $profile?->establishment_email ?? $profile?->resume_email ?? $user->email,
            'phone' => $profile?->contact_person_phone ?? $profile?->phone,
            'address' => $profile?->address,
        ];
        $requestStats = [
            'open' => (clone $registrations)->whereIn('status', ['open', 'submitted'])->count(),
            'under_review' => (clone $registrations)->where('status', 'under_review')->count(),
            'resolved' => (clone $registrations)->whereIn('status', ['accepted', 'resolved'])->count(),
        ];
        $submittedRequests = (clone $registrations)->latest()->take(5)->get();
        $associationUser = $user;

        return view('dashboard.association.dashboard', compact(
            'associationUser',
            'profileSummary',
            'requestStats',
            'submittedRequests'
        ));
    }

    public function acceptedRequests(Request $request): View
    {
        $acceptedRequests = AssociationRegistration::where('user_id', $request->user()->id)
            ->whereIn('status', ['accepted', 'resolved'])
            ->latest()
            ->get();

        return view('dashboard.association.accepted-requests', compact('acceptedRequests'));
    }

    public function submittedRequests(Request $request): View
    {
        $submittedRequests = AssociationRegistration::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dashboard.association.submitted-requests', compact('submittedRequests'));
    }

    public function registrationForm(): View
    {
        return view('dashboard.association.registration-form');
    }

    public function submitRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date_accomplished' => ['nullable', 'string', 'max:30'],
            'association_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'contact_no' => ['nullable', 'string', 'max:50'],
            'contact_mobile' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:1000'],
            'president_first_name' => ['required', 'string', 'max:255'],
            'president_middle_name' => ['nullable', 'string', 'max:255'],
            'president_last_name' => ['required', 'string', 'max:255'],
            'president_email' => ['nullable', 'email', 'max:255'],
            'president_landline' => ['nullable', 'string', 'max:50'],
            'president_mobile' => ['nullable', 'string', 'max:50'],
            'president_address' => ['required', 'string', 'max:1000'],
            'gender' => ['nullable', 'string', 'max:100'],
            'date_organized' => ['required', 'string', 'max:30'],
            'date_cbl_ratification' => ['nullable', 'string', 'max:30'],
            'place_of_operation' => ['required', 'string', 'max:5000'],
            'male_members' => ['required', 'integer', 'min:0'],
            'female_members' => ['required', 'integer', 'min:0'],
            'total_members' => ['nullable', 'integer', 'min:0'],
            'occupation' => ['required', 'array', 'min:1'],
            'occupation.*' => ['string', 'max:120'],
            'occupation_ag_others_specify' => ['nullable', 'string', 'max:255'],
            'occupation_other_text' => ['nullable', 'string', 'max:255'],
            'occupation_required' => ['accepted'],
            'declaration' => ['accepted'],
            'signature_location' => ['nullable', 'string', 'max:255'],
            'sworn_day' => ['nullable', 'string', 'max:20'],
            'sworn_month' => ['nullable', 'string', 'max:50'],
            'sworn_year' => ['nullable', 'string', 'max:10'],
            'id_no' => ['nullable', 'string', 'max:100'],
            'id_issued_by' => ['nullable', 'string', 'max:255'],
            'id_issued_on' => ['nullable', 'string', 'max:30'],
            'doc_no' => ['nullable', 'string', 'max:100'],
            'page_no' => ['nullable', 'string', 'max:100'],
            'book_no' => ['nullable', 'string', 'max:100'],
            'series_of' => ['nullable', 'string', 'max:100'],
            'president_signature' => ['required', 'string', 'max:255'],
            'signature_date' => ['nullable', 'date'],
            'date_received' => ['nullable', 'string', 'max:30'],
            'constitution_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'financial_report' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'additional_documents' => ['nullable', 'array', 'max:10'],
            'additional_documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $userId = $request->user()->id;
        $documentPaths = [];
        foreach (['constitution_document', 'financial_report'] as $field) {
            if ($request->hasFile($field)) {
                $documentPaths[$field] = $request->file($field)->store('association-registrations/'.$userId);
            }
        }
        foreach ($request->file('additional_documents', []) as $index => $file) {
            $documentPaths['additional_documents'][$index] = $file->store('association-registrations/'.$userId);
        }

        $formData = collect($validated)
            ->except(['constitution_document', 'financial_report', 'additional_documents'])
            ->all();
        $contactPerson = trim($validated['president_first_name'].' '.$validated['president_last_name']);

        AssociationRegistration::create([
            'user_id' => $userId,
            'subject' => 'Worker Association Registration',
            'association_name' => $validated['association_name'],
            'request_type' => 'Worker Association Registration',
            'contact_person' => $contactPerson,
            'status' => 'submitted',
            'form_data' => $formData,
            'documents' => $documentPaths,
        ]);

        return redirect()
            ->route('association.submitted-requests')
            ->with('status', 'Association registration submitted successfully.');
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile;

        $associationProfile = (object) [
            'association_name' => $profile?->company_name ?? $profile?->business_name ?? '',
            'contact_person' => $profile?->contact_person_name ?? $profile?->establishment_contact_person ?? $user->name,
            'phone' => $profile?->contact_person_phone ?? $profile?->phone ?? '',
            'email' => $profile?->establishment_email ?? $profile?->resume_email ?? $user->email,
            'address' => $profile?->address ?? '',
        ];

        return view('dashboard.association.profile', compact('associationProfile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'association_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $profile = $request->user()->profile()->firstOrNew();
        $profile->fill([
            'company_name' => $validated['association_name'],
            'contact_person_name' => $validated['contact_person'],
            'contact_person_phone' => $validated['phone'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'establishment_email' => $validated['email'],
            'address' => $validated['address'] ?? null,
        ]);
        $profile->save();

        return redirect()
            ->route('association.profile')
            ->with('status', 'Association profile updated successfully.');
    }
}
