<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Masuk') | {{ config('app.name', 'Wonderful Rotan') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="Aplikasi Perhitungan Harga Pokok Produksi UMKM Wonderful Rotan" name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('src/assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('src/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- icons -->
    <link href="{{ asset('src/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="authentication-bg" data-layout-color="light">

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-4 col-lg-5">
                    <div class="card">

                        <!-- Logo -->
                        <div class="card-header pt-4 pb-4 text-center bg-primary">
                            <a href="{{ url('/') }}">
                                <span><img src="{{ asset('src/assets/images/logo-white.png') }}" alt="{{ config('app.name') }}" height="40"></span>
                            </a>
                        </div>

                        <div class="card-body p-4">
                            {{ $slot }}
                        </div> <!-- end card-body -->
                    </div>
                    <!-- end card -->

                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <p class="text-muted">&copy;
                                <script>document.write(new Date().getFullYear())</script>
                                {{ config('app.name', 'Wonderful Rotan') }}
                            </p>
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <!-- Vendor js -->
    <script src="{{ asset('src/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('src/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('src/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('src/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('src/assets/libs/feather-icons/feather.min.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('src/assets/js/app.min.js') }}"></script>
</body>

</html>
