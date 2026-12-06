<!DOCTYPE html>
<html lang="zxx">
    <head>
        @include('landing.layouts.head')
    </head>
    <body>
        <!--====== Start Preloader ======-->
        <div class="preloader">
            <div class="loading-wrapper">
                <div class="loading"></div>
                <div id="loading-icon"><img src="{{ asset('landing/images/loader.png') }}" alt="loader"></div>
            </div>
        </div><!--====== End Preloader ======-->
        <!--====== Start Overlay ======-->
        <div class="offcanvas__overlay"></div>
        <!--=== Start  Header Area  ===-->
        @include('landing.layouts.header')
        <!--=== End  Header Area  ===-->
        <!--======  Smooth Wrapper  ======-->
        <div id="smooth-wrapper">
            <div id="smooth-content">
                @yield('content')
                <!--======  Start Footer  ======-->
                @include('landing.layouts.footer')
            </div>
        </div>
        @include('landing.layouts.script')
    </body>
</html>