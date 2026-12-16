<!DOCTYPE html>
<html lang="en">
    <head>
        @include('teacher.layouts.head')
    </head>

    <body id="body" class="dark-sidebar">
        <!-- leftbar-tab-menu -->
        @include('teacher.layouts.sidebar')
        <!-- end leftbar-menu-->

        <!-- Top Bar Start -->
        @include('teacher.layouts.navbar')
        <!-- Top Bar End -->

        <div class="page-wrapper">
            <!-- Page Content-->
            <div class="page-content-tab">
                @yield('content')
                <!--end Rightbar-->
                
                <!--Start Footer-->
                @include('teacher.layouts.footer')
                <!--end footer-->
            </div>
            <!-- end page content -->
        </div>
        <!-- end page-wrapper -->

        <!-- Javascript  -->   
        @include('teacher.layouts.script')
    </body>
    <!--end body-->
</html>