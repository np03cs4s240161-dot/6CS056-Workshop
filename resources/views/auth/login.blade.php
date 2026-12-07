@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="page-header compact">
        <h1>Log in</h1>
    </div>

    <form action="{{ route('login') }}" method="POST" class="record-form">
        @csrf
        <x-form-input name="email" label="Email" type="email" autocomplete="username" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

        <div class="form-actions">
            <button type="submit" class="btn">Log in</button>
            <a href="{{ route('register') }}">Create an account</a>
        </div>
    </form>
@endsection
