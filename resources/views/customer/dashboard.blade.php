@extends('layouts.dashboard')

@section('page-title', 'Customer dashboard')

@section('content')
    <p class="dashboard-label">Customer area</p>
    <h1 class="dashboard-title" id="dashboard-title">Welcome, {{ auth()->user()->name }}.</h1>
    <p class="dashboard-description">You’re signed in to The Village Bookshop.</p>
@endsection
