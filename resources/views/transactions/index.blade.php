@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>My Transactions</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('transaction.create') }}" class="btn btn-primary">
                Add Transaction
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($transactions->isEmpty())
        <div class="alert alert-info">
            No transactions yet. <a href="{{ route('transaction.create') }}">Add one</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Subscription</th>
                        <th>Bank Account</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->date->format('M d, Y') }}</td>
                            <td>{{ $transaction->description }}</td>
                            <td><strong>${{ number_format($transaction->amount, 2) }}</strong></td>
                            <td>
                                @if ($transaction->subscription)
                                    <span class="badge bg-info">{{ $transaction->subscription->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($transaction->bankAccount)
                                    <small>{{ $transaction->bankAccount->name }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('transaction.show', $transaction->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('transaction.edit', $transaction->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('transaction.destroy', $transaction->id) }}" style="display:inline;">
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

        @if ($transactions->hasPages())
            <nav>
                {{ $transactions->links('pagination::bootstrap-4') }}
            </nav>
        @endif
    @endif
</div>
@endsection
