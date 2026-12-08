@extends(error_layout())

@php
    $error_number = 419;
    $pageTitle = 'Page Expired';
@endphp

@section('title', $pageTitle)

@section('description')
    @php
        $default_error_message = "Please <a href='javascript:history.back()''>go back</a> and try again, or return to <a href='".url('/admin/login')."'>dashboard</a>.";
    @endphp
    {!! isset($exception)? ($exception->getMessage()?$exception->getMessage():$default_error_message): $default_error_message !!}
@endsection
