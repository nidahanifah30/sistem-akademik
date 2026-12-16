<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Login - Sistem Akademik')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('auth/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('auth/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('auth/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('auth/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    @stack('styles')
</head>