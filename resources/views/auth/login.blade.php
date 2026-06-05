@extends('layouts.base')

@section('content')
<div style="max-width: 400px; margin: 50px auto;">
    <h2>Login</h2>

    @if ($errors->any())
        <div style="color: red; background-color: #ffe6e6; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/auth/login" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Password:</label><br>
            <input type="password" name="password" required style="width: 100%; padding: 5px;">
        </div>

        <button type="submit" style="padding: 8px 15px;">Login</button>
    </form>

    <p style="margin-top: 20px;">Don't have an account? <a href="/auth/register">Register</a></p>
</div>
@endsection


