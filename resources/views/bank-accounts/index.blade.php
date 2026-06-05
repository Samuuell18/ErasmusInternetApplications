@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>My Bank Accounts</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('bank-account.create') }}" class="btn btn-primary">
                Add Bank Account
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($bankAccounts->isEmpty())
        <div class="alert alert-info">
            No bank accounts yet. <a href="{{ route('bank-account.create') }}">Add one</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Transactions</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bankAccounts as $account)
                        <tr>
                            <td><strong>{{ $account->name }}</strong></td>
                            <td>{{ $account->transactions->count() }}</td>
                            <td>{{ $account->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('bank-account.show', $account->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('bank-account.edit', $account->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('bank-account.destroy', $account->id) }}" style="display:inline;">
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

        @if ($bankAccounts->hasPages())
            <nav>
                {{ $bankAccounts->links('pagination::bootstrap-4') }}
            </nav>
        @endif
    @endif
</div>
@endsection
