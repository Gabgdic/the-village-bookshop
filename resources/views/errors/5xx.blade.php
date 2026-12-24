@php
    $status = $exception->getStatusCode();
    $details = $status === 503
        ? [
            'eyebrow' => 'The bookshop is taking a short break',
            'title' => 'We will be back soon.',
            'message' => 'The shop is temporarily unavailable. Please try again in a little while.',
        ]
        : [
            'eyebrow' => 'A little bookshop hiccup',
            'title' => 'Something went wrong behind the shelves.',
            'message' => 'We could not complete your request just now. Please try again shortly.',
        ];
@endphp

@extends('errors.layout')

@section('page-title', $details['title'])
@section('status', $status)
@section('eyebrow', $details['eyebrow'])
@section('heading', $details['title'])
@section('message', $details['message'])
