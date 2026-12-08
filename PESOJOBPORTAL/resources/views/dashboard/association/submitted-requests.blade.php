@extends('layouts.dashboard')

@section('title', 'Submitted Requests | Association Portal')

@section('content')
    <section aria-label="Submitted association requests">
        <div class="dashboard-topbar">
            <div>
                <div class="dashboard-topbar-title">Submitted Requests</div>
                <div class="dashboard-topbar-subtitle">Track requests sent to PESO</div>
            </div>
        </div>
        <div class="dashboard-section-card p-4">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-list-check text-primary fs-3" aria-hidden="true"></i>
                <div>
                    <h1 class="h5 fw-bold">No submitted requests to show</h1>
                    <p class="text-muted mb-3">Association request submission and tracking will appear here when that service is available.</p>
                    <a href="{{ route('association.dashboard') }}" class="btn btn-outline-primary btn-sm">Back to dashboard</a>
                </div>
            </div>
        </div>
    </section>
@endsection
