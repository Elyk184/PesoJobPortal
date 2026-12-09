@extends('layouts.dashboard')

@section('title', 'Submitted Requests')

@section('dashboard-mobile-brand')
    <div class="dashboard-mobile-brand">
        <img src="{{ asset('images/logo.png') }}" alt="PESO Logo">
        <span>OFW Portal</span>
    </div>
@endsection

@section('dashboard-sidebar')
    @include('dashboard.partials.ofw-nav')
@endsection

@section('content')
<section class="dashboard-section-card p-4">
    <h1 class="h4 fw-bold mb-2">Submitted Requests</h1>
    <p class="text-muted mb-4">Track the status of your OWWA RFA submissions.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($submittedRequests->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Ticket Number</th>
                        <th>Request</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submittedRequests as $submission)
                        <tr>
                            <td>{{ $submission->e_cares_ticket_number ?: 'Not provided' }}</td>
                            <td>OWWA Request for Assistance</td>
                            <td>
                                <span class="badge {{ $submission->status === 'accepted' ? 'text-bg-success' : 'text-bg-warning text-dark' }}">
                                    {{ ucfirst($submission->status ?? 'submitted') }}
                                </span>
                            </td>
                            <td>{{ optional($submission->created_at)->format('M d, Y h:i A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $submittedRequests->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info mb-0">You have no submitted OWWA RFA requests yet.</div>
    @endif
</section>
@endsection
