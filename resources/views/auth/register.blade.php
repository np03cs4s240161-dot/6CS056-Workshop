@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="page-header compact">
        <h1>Create an account</h1>
    </div>

    <form action="{{ route('register') }}" method="POST" class="record-form">
        @csrf
        <x-form-input name="name" label="Name" autocomplete="name" required />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" minlength="8" required />
        <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" minlength="8" required />

        <div class="form-actions">
            <button type="submit" class="btn">Register</button>
            <a href="{{ route('login') }}">Already have an account?</a>
        </div>
    </form>
@endsection
