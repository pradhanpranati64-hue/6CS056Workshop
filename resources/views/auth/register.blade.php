@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>
    @if($teamInvitation)
        <p>You have been invited to join {{ $teamInvitation['teamName'] }}.</p>
    @endif
    @include('partials.errors')
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <p>
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
        </p>
        <p>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </p>
        <p>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </p>
        <p>
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </p>
        <button type="submit">Register</button>
    </form>
    <a href="{{ route('login') }}">Already registered? Login</a>
@endsection
