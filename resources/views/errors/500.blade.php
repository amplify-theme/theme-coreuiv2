@extends(error_layout())

@php
    $error_number = 500;
    $pageTitle = 'Server Error';
@endphp

@section('title', $pageTitle)

@section('description')
    @php
        $default_error_message = "An internal server error has occurred. If the error persists please contact the development team.";
    @endphp
    {!! isset($exception)? ($exception->getMessage()?$exception->getMessage():$default_error_message): $default_error_message !!}
@endsection
