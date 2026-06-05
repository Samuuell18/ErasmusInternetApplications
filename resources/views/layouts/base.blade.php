<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">💰 Subscription Manager</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        @if (Auth::check())
            @if (Auth::user()->role !== 'admin')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('subscription.index') }}">My Subscriptions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('transaction.index') }}">Transactions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bank-account.index') }}">Bank Accounts</a>
                </li>
            @endif
            @if (Auth::user()->role === 'admin')
              <li class="nav-item">
                <a class="nav-link" href="/admin/subscriptions">All Subscriptions</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin/transactions">All Transactions</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin/bank-accounts">All Bank Accounts</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin/users">Users</a>
              </li>
            @endif
        @endif
      </ul>
      <ul class="navbar-nav ms-auto">
        @if (Auth::check())
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                    {{Auth::user()->name}} @if(Auth::user()->role === 'admin') <span class="badge bg-danger">Admin</span> @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="/auth/logout">Logout</a></li>
                </ul>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link" href="/auth/login">Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/auth/register">Register</a>
            </li>
        @endif
      </ul>
    </div>
  </div>
</nav>

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<x-footer/>
</body>
</html>
