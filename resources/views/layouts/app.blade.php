<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Jiwaya') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('assets/css/Jiwaya.style.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
     href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @stack('styles')
</head>
<body>
    <div id="ihealth-layout" class="theme-red">

        <!-- main body area -->
        <div class="main p-5">
            <div class="body d-flex py-4">
                <div class="container-xxl">
                    <div class="row g-0">
                        <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center rounded-lg">
                            <div style="max-width: 25rem;">
                                <div class="text-center mb-5">
                                <i class="icofont-blood-drop" style="font-size: 90px;"></i>
                                </div>
                                <div class="mb-5">
                                    <h4 class="color-900 text-center">Jiwaya | Help Save A Life</h4>
                                </div>
                                <!-- Image block -->
                                <div class="text-center">
                                    <img src="{{asset('assets/images/Logo.png')}}" alt="login-img" width="300">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 d-flex justify-content-center align-items-center border-0 rounded-lg px-4 my-4">
                            @yield('content')
                        </div>
                    </div> <!-- End Row -->
                </div>
            </div>
        </div>
    </div>
    <!-- Scripts -->
    <script src="{{ asset('assets/plugin/jquery/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/libscripts.bundle.js') }}" defer></script>

    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    @if (session('success_msg'))
        <script>
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }
            toastr.success("{{ session('success_msg') }}");
        </script>
    @endif
    @if (session('error_msg'))
        <script>
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }
            toastr["error"]("{{ session('error_msg') }}");
        </script>
    @endif
    @stack("scripts");
</body>
</html>
