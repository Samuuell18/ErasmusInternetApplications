@extends('layouts.base')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">All Bank Accounts</h1>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($bankAccounts->isEmpty())
                <p class="text-muted">No bank accounts found.</p>
            @else
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Account Name</th>
                            <th>Transactions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bankAccounts as $account)
                            <tr>
                                <td>{{ $account->user->name }}</td>
                                <td>{{ $account->name }}</td>
                                <td>{{ $account->transactions->count() }}</td>
                                <td>
                                    <a href="{{ route('bank-account.show', $account->id) }}" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-center">
                    {{ $bankAccounts->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
