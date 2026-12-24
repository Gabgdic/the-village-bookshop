@php
    $status = $exception->getStatusCode();
    $details = match ($status) {
        403 => [
            'eyebrow' => 'A shelf with restricted access',
            'title' => 'This page is off-limits.',
            'message' => 'Your account does not have permission to view this page.',
        ],
        404 => [
            'eyebrow' => 'A page out of place',
            'title' => 'We could not find that page.',
            'message' => 'It may have moved to another shelf, or the address may be incorrect.',
        ],
        419 => [
            'eyebrow' => 'Your session has expired',
            'title' => 'Let us start that again.',
            'message' => 'Your session expired before the request could be completed. Please return and try again.',
        ],
        429 => [
            'eyebrow' => 'A brief pause',
            'title' => 'You are turning pages too quickly.',
            'message' => 'Please wait a moment before trying again.',
        ],
        default => [
            'eyebrow' => 'A request issue',
            'title' => 'We could not complete that request.',
            'message' => 'Check the address and try again from the bookshop.',
        ],
    };
@endphp

@extends('errors.layout')

@section('page-title', $details['title'])
@section('status', $status)
@section('eyebrow', $details['eyebrow'])
@section('heading', $details['title'])
@section('message', $details['message'])
