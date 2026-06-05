@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">All Transactions</h1>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($transactions->isEmpty())
                <p class="text-muted">No transactions found.</p>
            @else
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Subscription</th>
                            <th>Bank Account</th>
                            <th>Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->user->name }}</td>
                                <td>{{ $transaction->date->format('Y-m-d') }}</td>
                                <td>{{ $transaction->description }}</td>
                                <td>{{ $transaction->subscription->name ?? 'N/A' }}</td>
                                <td>{{ $transaction->bankAccount->name ?? 'N/A' }}</td>
                                <td>${{ number_format($transaction->amount, 2) }}</td>
                                <td>
                                    <a href="{{ route('transaction.show', $transaction->id) }}" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center">
                    {{ $transactions->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
