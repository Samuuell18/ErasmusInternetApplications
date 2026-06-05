@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <h1>All Subscriptions - Admin Dashboard</h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($subscriptions->isEmpty())
        <div class="alert alert-info">No subscriptions found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Name</th>
                        <th>Cost</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subscriptions as $subscription)
                        <tr>
                            <td>{{ $subscription->user->name }} ({{ $subscription->user->email }})</td>
                            <td>{{ $subscription->name }}</td>
                            <td>${{ number_format($subscription->cost, 2) }}</td>
                            <td>
                                @if ($subscription->category)
                                    <span class="badge bg-secondary">{{ $subscription->category }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($subscription->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif ($subscription->status === 'paused')
                                    <span class="badge bg-warning">Paused</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                            <td>{{ $subscription->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($subscriptions->hasPages())
            <nav>
                {{ $subscriptions->links('pagination::bootstrap-4') }}
            </nav>
        @endif
    @endif
</div>
@endsection
