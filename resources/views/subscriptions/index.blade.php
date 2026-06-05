@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>My Subscriptions</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('subscription.create') }}" class="btn btn-primary">
                Add New Subscription
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($subscriptions->isEmpty())
        <div class="alert alert-info">
            No subscriptions yet. <a href="{{ route('subscription.create') }}">Create one</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Cost</th>
                        <th>Category</th>
                        <th>Renewal</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subscriptions as $subscription)
                        <tr>
                            <td>
                                <strong>{{ $subscription->name }}</strong>
                                @if (Auth::user()->role === 'admin' && $subscription->user_id !== Auth::id())
                                    <br>
                                    <small class="text-muted">by {{ $subscription->user->name }}</small>
                                @endif
                            </td>
                            <td>${{ number_format($subscription->cost, 2) }}</td>
                            <td>
                                @if ($subscription->category)
                                    <span class="badge bg-secondary">{{ $subscription->category }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                {{ $subscription->renewal_date->format('M d, Y') }}
                                <br>
                                <small class="text-muted">{{ ucfirst($subscription->renewal_period) }}</small>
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
                            <td>
                                <a href="{{ route('subscription.show', $subscription->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('subscription.edit', $subscription->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('subscription.destroy', $subscription->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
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
