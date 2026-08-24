<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>@yield('title', env('APP_NAME'))</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <!-- Custom Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />



    <!-- Custom Global Styling Match -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Navbar Custom Style */
        .custom-navbar {
            background-color: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03) !important;
        }

        .custom-nav-link {
            color: #64748b !important;
            font-weight: 600;
            transition: color 0.2s ease;
            padding: 0.5rem 1rem !important;
            border-radius: 50px;
        }

        .custom-nav-link:hover,
        .custom-nav-link.active {
            color: #8c4161 !important;
            background-color: rgba(140, 65, 97, 0.06);
        }

        /* Footer Custom Style */
        .custom-footer {
            background-color: #ffffff !important;
            border-top: 1px solid rgba(226, 232, 240, 0.8) !important;
            color: #64748b;
        }

    </style>

    @yield('css')
</head>

<body class="d-flex flex-column h-100">
    <main class="flex-shrink-0">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light py-3 sticky-top custom-navbar">
            <div class="container px-5">
                {{-- <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none"
                    href="{{ route('front.index') }}">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm"
                        style="width: 38px; height: 38px; background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
                        <i class="bi bi-terminal-fill small"></i>
                    </div>
                    <span class="fw-bold text-dark" style="letter-spacing: -0.5px;">
                        {{ $settings['site_name'] ?? env('APP_NAME') }}
                    </span>
                </a> --}}
                <a class="navbar-brand d-flex align-items-center gap-3 text-decoration-none"
                    href="{{ route('front.index') }}">
                    <div class="rounded-3 text-white d-flex align-items-center justify-content-center fw-black shadow-md"
                        style="width: 40px; height: 40px; background: linear-gradient(135deg, #8c4161 0%, #b86287 100%); font-size: 1.1rem; border-radius: 12px !important;">
                        S
                    </div>
                    <div class="d-flex flex-column text-start">
                        <span class="fw-bold text-dark"
                            style="font-size: 0.875rem; letter-spacing: -0.025em; line-height: 1.2;">PORTFOLIO</span>
                        <span class="text-uppercase"
                            style="font-size: 9px; color: #94a3b8; font-weight: 700; letter-spacing: 0.1em;">Control
                            Panel</span>
                    </div>
                </a>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-1 small fw-bolder">
                        <li class="nav-item">
                            <a class="nav-link custom-nav-link {{ request()->routeIs('front.index') ? 'active' : '' }}"
                                href="{{ route('front.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link custom-nav-link {{ request()->routeIs('front.resume') ? 'active' : '' }}"
                                href="{{ route('front.resume') }}">Resume</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link custom-nav-link {{ request()->routeIs('front.projects') ? 'active' : '' }}"
                                href="{{ route('front.projects') }}">Projects</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link custom-nav-link {{ request()->routeIs('front.contact') ? 'active' : '' }}"
                                href="{{ route('front.contact') }}">Contact</a>
                        </li>
                        
                        @auth
                            <li class="nav-item ms-lg-2">
                                <a class="nav-link custom-nav-link text-success fw-bold"
                                    href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item ms-lg-2">
                                <a class="nav-link custom-nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content -->
        @yield('content')
    </main>

    <!-- Footer-->
    <footer class="py-4 mt-auto custom-footer">
        <div class="container px-5">
            <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                <div class="col-auto mb-2 mb-sm-0">
                    <div class="small m-0 text-muted">Copyright &copy; {{ date('Y') }}
                        <span class="fw-bold text-dark">{{ $settings['site_name'] ?? env('APP_NAME') }}</span>
                    </div>
                </div>
                <div class="col-auto">
                    <a class="small text-decoration-none text-muted hover-primary" href="#!">Privacy</a>
                    <span class="mx-2 text-muted">&middot;</span>
                    <a class="small text-decoration-none text-muted hover-primary" href="#!">Terms</a>
                    <span class="mx-2 text-muted">&middot;</span>
                    <a class="small text-decoration-none text-muted hover-primary"
                        href="{{ route('front.contact') }}">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="{{ asset('js/scripts.js') }}"></script>
    @yield('js')
</body>

</html>
