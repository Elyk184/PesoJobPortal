@extends('layouts.dashboard')

@section('title', 'Association Registration | Association Portal')

@section('content')
    <section aria-label="Association registration information">
        <div class="dashboard-topbar">
            <div>
                <div class="dashboard-topbar-title">Association Registration</div>
                <div class="dashboard-topbar-subtitle">Registration information for your portal account</div>
            </div>
        </div>
        <div class="dashboard-section-card p-3 p-lg-4">
            <h1 class="h5 fw-bold mb-2">Association account</h1>
            <p class="text-muted">Your portal account is registered as an Association account. Association-specific registration details and editing are not available yet.</p>
            <dl class="row mb-3">
                <dt class="col-sm-3 text-muted">Name</dt>
                <dd class="col-sm-9">{{ auth()->user()->name }}</dd>
                <dt class="col-sm-3 text-muted">Email</dt>
                <dd class="col-sm-9">{{ auth()->user()->email }}</dd>
            </dl>
            <a href="{{ route('association.dashboard') }}" class="btn btn-outline-primary btn-sm">Back to dashboard</a>
        </div>
    </section>
@endsection
