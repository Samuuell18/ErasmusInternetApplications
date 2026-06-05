@extends('layouts.base')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2 text-center">
            <h1 class="display-4">💰 Subscription Manager</h1>
            <p class="lead text-muted mt-4">Take control of your subscriptions</p>

            <div class="mt-5">
                @if (Auth::check())
                    <p class="h5">Welcome, {{ Auth::user()->name }}!</p>
            <div class="mt-4">
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.subscriptions') }}" class="btn btn-danger btn-lg">
                                Admin Panel - All Subscriptions
                            </a>
                            <a href="{{ route('admin.users') }}" class="btn btn-danger btn-lg ms-2">
                                Manage Users
                            </a>
                        @else
                            <a href="{{ route('subscription.index') }}" class="btn btn-primary btn-lg">
                                View My Subscriptions
                            </a>
                        @endif
                    </div>
                @else
                    <p class="mb-4">Manage all your subscriptions in one place</p>
                    <div>
                        <a href="/auth/login" class="btn btn-primary btn-lg me-2">Login</a>
                        <a href="/auth/register" class="btn btn-outline-primary btn-lg">Register</a>
                    </div>
                @endif
            </div>

            <div class="row mt-5 pt-5">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">📊 Track</h5>
                            <p class="card-text">Monitor all your subscriptions in one place</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">💡 Analyze</h5>
                            <p class="card-text">See where your money is going each month</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">🎯 Control</h5>
                            <p class="card-text">Manage and optimize your subscriptions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
