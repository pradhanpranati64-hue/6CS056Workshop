@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>
    @if($teamInvitation)
        <p>You have been invited to join {{ $teamInvitation['teamName'] }}.</p>
    @endif
    @include('partials.errors')
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <p>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </p>
        <p>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </p>
        <button type="submit">Login</button>
    </form>
    <a href="{{ route('register') }}">Create an account</a>
@endsection
