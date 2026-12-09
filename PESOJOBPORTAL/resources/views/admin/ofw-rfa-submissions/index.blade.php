@extends('layouts.admin-dashboard')

@section('title', 'OFW RFA Submissions | PESO Admin')

<?php
    $pageTitle = 'OFW RFA Submissions';
    $pageSubtitle = 'Review requests submitted by overseas Filipino workers';
    $pageIcon = 'bi-file-earmark-text';
?>

@section('content')
<div class="admin-dashboard">
    <div class="dashboard-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Submitted By</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th class="text-end">Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>{{ $submission->e_cares_ticket_number ?: 'Not provided' }}</td>
                            <td>{{ $submission->user?->name ?? 'Account deleted' }}</td>
                            <td>{{ $submission->created_at->format('M d, Y h:i A') }}</td>
                            <td><span class="badge text-bg-warning">{{ ucfirst($submission->status) }}</span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.ofw-rfa-submissions.show', $submission) }}">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No OFW RFA submissions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $submissions->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
