@extends('layouts.admin-dashboard')

@section('title', 'Review OFW RFA Submission | PESO Admin')

<?php
    $pageTitle = 'Review OFW RFA Submission';
    $pageSubtitle = 'Submitted by '.($submission->user?->name ?? 'Account deleted');
    $pageIcon = 'bi-file-earmark-text';
?>

@section('content')
<div class="admin-dashboard">
    <div class="dashboard-card p-4">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="text-muted">Ticket Number</div>
                <h2 class="h5 mb-0">{{ $submission->e_cares_ticket_number ?: 'Not provided' }}</h2>
            </div>
            <span class="badge text-bg-warning">{{ ucfirst($submission->status) }}</span>
        </div>

        <dl class="row">
            @foreach($submission->form_data as $key => $value)
                @continue(in_array($key, ['contract', 'passport'], true))
                <dt class="col-sm-4 text-capitalize">{{ str_replace('_', ' ', $key) }}</dt>
                <dd class="col-sm-8">{{ is_array($value) ? implode(', ', $value) : ($value ?: 'Not provided') }}</dd>
            @endforeach
        </dl>

        <h2 class="h6 fw-bold mt-4">Attachments</h2>
        <div class="d-flex flex-wrap gap-2">
            @forelse($submission->documents ?? [] as $key => $path)
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.ofw-rfa-submissions.document', [$submission, $key]) }}">
                    <i class="bi bi-download me-1"></i>{{ $key === 'contract' ? 'Employment Contract' : 'Passport' }}
                </a>
            @empty
                <span class="text-muted">No documents attached.</span>
            @endforelse
        </div>

        <a class="btn btn-outline-secondary mt-4" href="{{ route('admin.ofw-rfa-submissions') }}">
            <i class="bi bi-arrow-left me-1"></i>Back to submissions
        </a>
    </div>
</div>
@endsection
