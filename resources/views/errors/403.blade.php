@extends('layouts.app')

@section('title', 'Access denied')

@section('content')
    <div class="page-header">
        <h1>Access denied</h1>
    </div>
    <p>Your account does not have permission to perform this action.</p>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to courses</a>
@endsection
