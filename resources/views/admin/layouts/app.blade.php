<!DOCTYPE html>
<html lang="zxx">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Management Admin</title>

    <link rel="icon" href="img/mini_logo.png" type="image/png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('css/bootstrap1.min.css')}}" />
    <!-- themefy CSS -->
    <link rel="stylesheet" href="{{asset('vendors/themefy_icon/themify-icons.css')}}" />
    <!-- select2 CSS -->
    <link rel="stylesheet" href="{{asset('vendors/niceselect/css/nice-select.css')}}" />
    <!-- owl carousel CSS -->
    <link rel="stylesheet" href="{{asset('vendors/owl_carousel/css/owl.carousel.css')}}" />
    <!-- gijgo css -->
    <link rel="stylesheet" href="{{asset('vendors/gijgo/gijgo.min.css')}}" />
    <!-- font awesome CSS -->
    <link rel="stylesheet" href="{{asset('vendors/font_awesome/css/all.min.css')}}" />
    <link rel="stylesheet" href="{{asset('vendors/tagsinput/tagsinput.css')}}" />
    <!-- date picker -->
    <link rel="stylesheet" href="{{asset('vendors/datepicker/date-picker.css')}}" />
    <!-- scrollabe  -->
    <link rel="stylesheet" href="{{asset('vendors/scroll/scrollable.css')}}" />
    <!-- datatable CSS -->
    <link rel="stylesheet" href="{{asset('vendors/datatable/css/jquery.dataTables.min.css')}}" />
    <link rel="stylesheet" href="{{asset('vendors/datatable/css/responsive.dataTables.min.css')}}" />
    <link rel="stylesheet" href="{{asset('vendors/datatable/css/buttons.dataTables.min.css')}}" />
    <!-- text editor css -->
    <link rel="stylesheet" href="{{asset('vendors/text_editor/summernote-bs4.css')}}" />
    <!-- morris css -->
    <link rel="stylesheet" href="{{asset('vendors/morris/morris.css')}}">
    <!-- metarial icon css -->
    <link rel="stylesheet" href="{{asset('vendors/material_icon/material-icons.css')}}" />

    <!-- menu css  -->
    <link rel="stylesheet" href="{{asset('css/metisMenu.css')}}">
    <!-- style CSS -->
    <link rel="stylesheet" href="{{asset('css/style1.css')}}" />
    <link rel="stylesheet" href="{{asset('css/colors/default.css')}}" id="colorSkinCSS">
</head>
<body class="crm_body_bg">
<!-- main content part here -->
@if(Auth::guard('admin')->check())
 <!-- sidebar  -->
@include('admin.layouts.partials.sidebar')
 <!--/ sidebar  -->

<section class="main_content dashboard_part large_header_bg">

    <!-- menu  -->
    @include('admin.layouts.partials.header')
    <!--/ menu  -->

    <div class="main_content_iner overly_inner ">
        <div class="container-fluid p-0 ">
            <!-- page title  -->
            <div class="row">
                <div class="col-12">
                    <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                        <div class="page_title_left d-flex align-items-center">
                            <h3 class="f_s_25 f_w_700 dark_text mr_30" >
                              @yield('pagetitle', 'Default Page Title')
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            @yield('content')
        </div>
    </div>
</section>
<!-- main content part end -->
@else
    @yield('loginpage')
@endif
<!-- footer  -->
@include('admin.layouts.partials.footer')
@stack('scripts')
<!-- footer  -->
</body>
</html>