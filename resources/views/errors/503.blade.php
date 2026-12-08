@extends(error_layout())

@php
    $error_number = 503;
    $pageTitle = 'Service Unavailable';
@endphp

@section('title', $pageTitle)

@section('description')
    @php
        $default_error_message = "The server is overloaded or down for maintenance. Please try again later.";
    @endphp
    {!! isset($exception)? ($exception->getMessage()?$exception->getMessage():$default_error_message): $default_error_message !!}
@endsection
