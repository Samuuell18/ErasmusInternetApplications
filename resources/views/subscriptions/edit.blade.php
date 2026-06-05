@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1>Edit Subscription</h1>

            <form action="{{ route('subscription.update', $subscription->id) }}" method="POST" class="mt-4">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Subscription Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $subscription->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="cost" class="form-label">Monthly Cost ($)</label>
                    <input type="number" step="0.01" class="form-control @error('cost') is-invalid @enderror" id="cost" name="cost" value="{{ old('cost', $subscription->cost) }}" required>
                    @error('cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $subscription->category) }}" placeholder="e.g., Streaming, Tools, SaaS">
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="renewal_date" class="form-label">Renewal Date</label>
                    <input type="date" class="form-control @error('renewal_date') is-invalid @enderror" id="renewal_date" name="renewal_date" value="{{ old('renewal_date', $subscription->renewal_date->format('Y-m-d')) }}" required>
                    @error('renewal_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="renewal_period" class="form-label">Renewal Period</label>
                    <select class="form-control @error('renewal_period') is-invalid @enderror" id="renewal_period" name="renewal_period" required>
                        <option value="weekly" {{ old('renewal_period', $subscription->renewal_period) === 'weekly' ? 'selected' : '' }}>Weekly</option>
                        <option value="monthly" {{ old('renewal_period', $subscription->renewal_period) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="quarterly" {{ old('renewal_period', $subscription->renewal_period) === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                        <option value="yearly" {{ old('renewal_period', $subscription->renewal_period) === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('renewal_period') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="active" {{ old('status', $subscription->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="paused" {{ old('status', $subscription->status) === 'paused' ? 'selected' : '' }}>Paused</option>
                        <option value="cancelled" {{ old('status', $subscription->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Subscription</button>
                    <a href="{{ route('subscription.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
