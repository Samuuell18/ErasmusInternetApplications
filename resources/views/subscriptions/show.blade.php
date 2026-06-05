@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>{{ $subscription->name }}</h1>
                <div>
                    <a href="{{ route('subscription.edit', $subscription->id) }}" class="btn btn-warning">Edit</a>
                    <form method="POST" action="{{ route('subscription.destroy', $subscription->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Cost:</dt>
                        <dd class="col-sm-9"><strong>${{ number_format($subscription->cost, 2) }}</strong></dd>

                        <dt class="col-sm-3">Category:</dt>
                        <dd class="col-sm-9">{{ $subscription->category ?? 'N/A' }}</dd>

                        <dt class="col-sm-3">Renewal Date:</dt>
                        <dd class="col-sm-9">{{ $subscription->renewal_date->format('M d, Y') }}</dd>

                        <dt class="col-sm-3">Renewal Period:</dt>
                        <dd class="col-sm-9">{{ ucfirst($subscription->renewal_period) }}</dd>

                        <dt class="col-sm-3">Status:</dt>
                        <dd class="col-sm-9">
                            @if ($subscription->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif ($subscription->status === 'paused')
                                <span class="badge bg-warning">Paused</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Created:</dt>
                        <dd class="col-sm-9">{{ $subscription->created_at->format('M d, Y H:i') }}</dd>

                        <dt class="col-sm-3">Updated:</dt>
                        <dd class="col-sm-9">{{ $subscription->updated_at->format('M d, Y H:i') }}</dd>
                    </dl>
                </div>
            </div>

            <a href="{{ route('subscription.index') }}" class="btn btn-secondary mt-3">Back to List</a>
        </div>
    </div>
</div>
@endsection
