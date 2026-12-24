@extends('layouts.dashboard')

@section('page-title', 'Admin dashboard')

@section('content')
    <p class="dashboard-label">Admin area</p>
    <h1 class="dashboard-title" id="dashboard-title">Welcome, {{ auth()->user()->name }}.</h1>
    <p class="dashboard-description">You have administrator access to The Village Bookshop.</p>
@endsection
