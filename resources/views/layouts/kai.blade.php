
<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>@yield('title', 'Inventory - PT Gema Bumi Arta')</title>

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
    >

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- FAVICON --}}
    <link
        rel="icon"
        href="{{ asset('images/elpigi.png') }}"
        type="image/png"
    >

    {{-- FONT --}}
    <script src="{{ asset('template') }}/assets/js/plugin/webfont/webfont.min.js"></script>

    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    >

    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: [
                    "{{ asset('template') }}/assets/css/fonts.min.css"
                ],
            },
        });
    </script>

    {{-- CSS TEMPLATE --}}
    <link
        rel="stylesheet"
        href="{{ asset('template') }}/assets/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('template') }}/assets/css/plugins.min.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('template') }}/assets/css/kaiadmin.min.css"
    >

    {{-- CUSTOM PAGE CSS --}}
    @stack('styles')

    {{-- GLOBAL CUSTOM CSS --}}
    <style>

        /* =====================================================
           GLOBAL
        ===================================================== */

        html,
        body {
            min-height: 100%;
            width: 100%;
            max-width: 100%;
        }

        body {
            background: #f4f6f9;
            overflow-x: hidden;
        }

        .wrapper {
            position: relative;
            width: 100%;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 600;
        }

        .navbar-header {
            background: #ffffff !important;
        }

        .logo-header {
            background: #1e293b !important;
        }

        .footer {
            font-size: 13px;
            color: #666;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
        }


        /* =====================================================
           SIDEBAR DAN MAIN PANEL
        ===================================================== */

        .sidebar {
            z-index: 1100 !important;
        }

        .main-panel {
            position: relative;
            z-index: 1;
            min-width: 0;
        }


        /* =====================================================
           CONTENT WRAPPER
           Default untuk halaman biasa
        ===================================================== */

        .main-panel > .container {
            min-width: 0;
        }


        /* =====================================================
           DETAIL PAGE FULL WIDTH
           Aktif jika halaman menggunakan:
           content_wrapper_class = detail-content-wrapper
        ===================================================== */

        .main-panel > .detail-content-wrapper {
    display: block !important;
    position: relative !important;

    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;

    margin: 0 !important;
    padding: 55px 0 0 !important;

    box-sizing: border-box !important;
}

        .main-panel > .detail-content-wrapper > .detail-content-inner {
            display: block !important;

            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;

            margin: 0 !important;
            padding: 0 !important;

            box-sizing: border-box !important;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 991px) {

            .main-panel > .detail-content-wrapper {
                width: 100% !important;
            }

        }

        @media (max-width: 576px) {

            .footer .container-fluid {
                flex-direction: column;
                gap: 8px;
            }

        }


        /* =====================================================
           PRINT
        ===================================================== */

        @media print {

            html,
            body {
                width: 100% !important;
                max-width: 100% !important;
                min-height: 0 !important;
                overflow: visible !important;
                background: #fff !important;
            }

            .wrapper {
                width: 100% !important;
                min-height: 0 !important;
                overflow: visible !important;
            }

            .main-panel {
                width: 100% !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            .main-panel > .detail-content-wrapper,
            .main-panel > .detail-content-wrapper > .detail-content-inner {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

        }

    </style>

</head>


<body>

    @include('sweetalert::alert')

    <div class="wrapper">

        {{-- =================================================
             SIDEBAR
        ================================================== --}}

        <x-Sidebar />


        {{-- =================================================
             MAIN PANEL
        ================================================== --}}

        <div class="main-panel">


            {{-- =================================================
                 HEADER DAN NAVBAR
            ================================================== --}}

            <div class="main-header">

                {{-- LOGO HEADER --}}
                <div class="main-header-logo">

                    <div
                        class="logo-header"
                        data-background-color="dark"
                    >

                        <a
                            href="{{ url('/home') }}"
                            class="logo text-white fw-bold"
                        >
                            Inventory LPG
                        </a>

                        <div class="nav-toggle">

                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>

                        </div>

                    </div>

                </div>


                {{-- NAVBAR --}}
                <nav class="navbar navbar-header navbar-expand-lg border-bottom">

                    <div class="container-fluid">

                        <ul class="navbar-nav ms-auto align-items-center">

                            {{-- PROFILE ADMIN --}}
                            <li class="nav-item dropdown">

                                <a
                                    class="dropdown-toggle profile-pic"
                                    href="#"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >

                                    <div class="avatar-sm">

                                        <img
                                            src="{{ asset('template') }}/assets/img/profile.jpg"
                                            class="avatar-img rounded-circle"
                                            alt="Administrator"
                                        >

                                    </div>

                                    <span class="ms-2 fw-semibold">
                                        {{ auth()->user()->name }}
                                    </span>

                                </a>


                                {{-- DROPDOWN PROFILE --}}
                                <ul class="dropdown-menu dropdown-menu-end">

                                    <li class="px-3 py-2">

                                        <strong>
                                            {{ auth()->user()->name }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ auth()->user()->email }}
                                        </small>

                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>

                                        <a
                                            class="dropdown-item text-danger"
                                            href="{{ route('logout') }}"
                                            onclick="
                                                event.preventDefault();
                                                document.getElementById('logout-form').submit();
                                            "
                                        >
                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Logout
                                        </a>

                                        <form
                                            id="logout-form"
                                            action="{{ route('logout') }}"
                                            method="POST"
                                            class="d-none"
                                        >
                                            @csrf
                                        </form>

                                    </li>

                                </ul>

                            </li>

                        </ul>

                    </div>

                </nav>

            </div>


            {{-- =================================================
                 CONTENT
            ================================================== --}}

            <div class="@yield('content_wrapper_class', 'container')">

                <div class="page-inner @yield('content_inner_class', '')">

                    {{-- PAGE HEADER DEFAULT --}}
                    @unless(View::hasSection('hide_page_header'))

                        <div class="page-header">

                            <h4 class="page-title">
                                @yield('page_title', 'Dashboard')
                            </h4>

                        </div>

                    @endunless


                    {{-- HALAMAN --}}
                    @yield('content')

                </div>

            </div>


            {{-- =================================================
                 FOOTER
            ================================================== --}}

            <footer class="footer">

                <div class="container-fluid d-flex justify-content-between">

                    <div>
                        © {{ date('Y') }}
                        <strong>PT Gema Bumi Arta</strong>
                    </div>

                    <div>
                        Inventory System PT Gema Bumi Arta Depok
                    </div>

                </div>

            </footer>

        </div>

    </div>


    {{-- =====================================================
         JAVASCRIPT
    ====================================================== --}}

    <script src="{{ asset('template') }}/assets/js/core/jquery-3.7.1.min.js"></script>

    <script src="{{ asset('template') }}/assets/js/core/popper.min.js"></script>

    <script src="{{ asset('template') }}/assets/js/core/bootstrap.min.js"></script>


    {{-- PLUGINS --}}
    <script src="{{ asset('template') }}/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <script src="{{ asset('template') }}/assets/js/plugin/chart.js/chart.min.js"></script>

    <script src="{{ asset('template') }}/assets/js/plugin/datatables/datatables.min.js"></script>

    <script src="{{ asset('template') }}/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <script src="{{ asset('template') }}/assets/js/plugin/sweetalert/sweetalert.min.js"></script>


    {{-- KAIADMIN --}}
    <script src="{{ asset('template') }}/assets/js/kaiadmin.min.js"></script>


    {{-- SELECT2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    {{-- CUSTOM PAGE JAVASCRIPT --}}
    @stack('script')

</body>
</html>
