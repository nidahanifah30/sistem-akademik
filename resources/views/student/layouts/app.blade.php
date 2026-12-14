<!DOCTYPE html>
<html lang="en">
    <head>
        @include('admin.layouts.head')
    </head>

    <body id="body" class="dark-sidebar">
        <!-- leftbar-tab-menu -->
        @include('admin.layouts.sidebar')
        <!-- end leftbar-menu-->

        <!-- Top Bar Start -->
        @include('admin.layouts.navbar')
        <!-- Top Bar End -->

        <div class="page-wrapper">
            <!-- Page Content-->
            <div class="page-content-tab">
                @yield('content')
                <!--end Rightbar-->
                
                <!--Start Footer-->
                @include('admin.layouts.footer')
                <!--end footer-->
            </div>
            <!-- end page content -->
        </div>
        <!-- end page-wrapper -->

        <!-- Javascript  -->   
        @include('admin.layouts.script')
    </body>
    <!--end body-->
</html>