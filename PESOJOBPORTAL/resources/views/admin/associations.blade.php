@extends('layouts.admin-dashboard')

@section('title', 'Associations | PESO Admin')

<?php
    $pageTitle = 'Associations';
    $pageSubtitle = 'Review worker association registration requests';
    $pageIcon = 'bi-people-fill';

    $filters = [
        'all'       => 'All Requests',
        'submitted' => 'Submitted Requests',
        'accepted'  => 'Accepted Requests',
        'rejected'  => 'Rejected Requests',
    ];
?>

@section('content')
<style>
    .assoc-action-btn {
        padding: 0.15rem 0.45rem;
        font-size: 0.72rem;
    }
    .assoc-action-btn i { font-size: 0.78rem; }
</style>
<div class="admin-dashboard">
    <div class="dashboard-card">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach($filters as $filterKey => $filterLabel)
                <a href="{{ route('admin.associations', ['filter' => $filterKey]) }}"
                   class="btn btn-sm {{ $filter === $filterKey ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $filterLabel }}
                    <span class="badge {{ $filter === $filterKey ? 'text-bg-light text-primary' : 'text-bg-primary' }} ms-1">
                        {{ $stats[$filterKey] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        @if($requests->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Submitted By</th>
                            <th>Association Name</th>
                            <th>Contact Person</th>
                            <th>Status</th>
                            <th>Submitted At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $req)
                            <tr>
                                <td>{{ $req->user?->name ?? 'Unknown User' }}</td>
                                <td>{{ $req->association_name }}</td>
                                <td>{{ $req->contact_person }}</td>
                                <td>
                                    <span class="badge {{ $req->status === 'accepted' ? 'text-bg-success' : ($req->status === 'rejected' ? 'text-bg-danger' : 'text-bg-warning text-dark') }}">
                                        {{ ucfirst($req->status ?? 'submitted') }}
                                    </span>
                                </td>
                                <td>{{ optional($req->created_at)->format('M d, Y h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $requests->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info mb-0">No association registration requests in this filter.</div>
        @endif
    </div>
</div>
@endsection
