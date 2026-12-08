@extends(error_layout())

@php
    $error_number = 403;
    $pageTitle = 'Access Forbidden';
@endphp

@section('title', $pageTitle)

@section('description')
    @php
        $default_error_message = "Please <a href='javascript:history.back()''>go back</a>.";
    @endphp
    {!! isset($exception)? ($exception->getMessage()?$exception->getMessage():$default_error_message): $default_error_message !!}
@endsection
