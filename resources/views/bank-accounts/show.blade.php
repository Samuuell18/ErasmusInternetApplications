@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>{{ $bankAccount->name }}</h1>
                <div>
                    <a href="{{ route('bank-account.edit', $bankAccount->id) }}" class="btn btn-warning">Edit</a>
                    <form method="POST" action="{{ route('bank-account.destroy', $bankAccount->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Created:</dt>
                        <dd class="col-sm-9">{{ $bankAccount->created_at->format('M d, Y H:i') }}</dd>

                        <dt class="col-sm-3">Transactions:</dt>
                        <dd class="col-sm-9">{{ $bankAccount->transactions->count() }}</dd>

                        <dt class="col-sm-3">Total Amount:</dt>
                        <dd class="col-sm-9"><strong>${{ number_format($bankAccount->transactions->sum('amount'), 2) }}</strong></dd>
                    </dl>
                </div>
            </div>

            @if ($bankAccount->transactions->isNotEmpty())
                <div class="mt-4">
                    <h3>Recent Transactions</h3>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Subscription</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bankAccount->transactions->sortByDesc('date')->take(10) as $transaction)
                                    <tr>
                                        <td>{{ $transaction->date->format('M d, Y') }}</td>
                                        <td>{{ $transaction->description }}</td>
                                        <td>${{ number_format($transaction->amount, 2) }}</td>
                                        <td>
                                            @if ($transaction->subscription)
                                                <small>{{ $transaction->subscription->name }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <a href="{{ route('bank-account.index') }}" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</div>
@endsection
