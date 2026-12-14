@include('auth.layouts.head')

<body id="body" class="auth-page" style="background-image: url('{{ asset('auth/images/p-1.png') }}'); background-size: cover; background-position: center center;">

    @yield('content')

@include('auth.layouts.script')