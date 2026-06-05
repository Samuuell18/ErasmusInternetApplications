@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4">Add Transaction</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('transaction.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="date" class="form-label">Date *</label>
                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date') }}" required>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount ($) *</label>
                    <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" step="0.01" value="{{ old('amount') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description *</label>
                    <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description') }}" required>
                </div>

                <div class="mb-3">
                    <label for="subscription_id" class="form-label">Subscription (Optional)</label>
                    <select class="form-select" id="subscription_id" name="subscription_id">
                        <option value="">-- None --</option>
                        @foreach ($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}">{{ $subscription->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="bank_account_id" class="form-label">Bank Account (Optional)</label>
                    <select class="form-select" id="bank_account_id" name="bank_account_id">
                        <option value="">-- None --</option>
                        @foreach ($bankAccounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
