<!DOCTYPE html>
<html lang="en">
    <head>
        @include('student.layouts.head')
    </head>

    <body id="body" class="dark-sidebar">
        <!-- leftbar-tab-menu -->
        @include('student.layouts.sidebar')
        <!-- end leftbar-menu-->

        <!-- Top Bar Start -->
        @include('student.layouts.navbar')
        <!-- Top Bar End -->

        <div class="page-wrapper">
            <!-- Page Content-->
            <div class="page-content-tab">
                @yield('content')
                <!--end Rightbar-->
                
                <!--Start Footer-->
                @include('student.layouts.footer')
                <!--end footer-->
            </div>
            <!-- end page content -->
        </div>
        <!-- end page-wrapper -->

        <!-- Javascript  -->   
        @include('student.layouts.script')
    </body>
    <!--end body-->
</html>