@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Transaction</h1>
                <div>
                    <a href="{{ route('transaction.edit', $transaction->id) }}" class="btn btn-warning">Edit</a>
                    <form method="POST" action="{{ route('transaction.destroy', $transaction->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Date:</dt>
                        <dd class="col-sm-9">{{ $transaction->date->format('M d, Y') }}</dd>

                        <dt class="col-sm-3">Amount:</dt>
                        <dd class="col-sm-9"><strong>${{ number_format($transaction->amount, 2) }}</strong></dd>

                        <dt class="col-sm-3">Description:</dt>
                        <dd class="col-sm-9">{{ $transaction->description }}</dd>

                        <dt class="col-sm-3">Subscription:</dt>
                        <dd class="col-sm-9">
                            @if ($transaction->subscription)
                                {{ $transaction->subscription->name }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Bank Account:</dt>
                        <dd class="col-sm-9">
                            @if ($transaction->bankAccount)
                                {{ $transaction->bankAccount->name }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Created:</dt>
                        <dd class="col-sm-9">{{ $transaction->created_at->format('M d, Y H:i') }}</dd>
                    </dl>
                </div>
            </div>

            <a href="{{ route('transaction.index') }}" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</div>
@endsection
