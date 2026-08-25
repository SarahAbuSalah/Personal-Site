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
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Tailwind (compiled via Vite) -->
    @vite(['resources/css/app.css'])

    @yield('css')
</head>

<body class="flex min-h-screen flex-col font-['Plus_Jakarta_Sans',sans-serif] bg-slate-50 text-slate-800">
    <main class="flex-1">
        <!-- Navigation-->
        <nav
            class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 py-3 shadow-[0_4px_20px_-2px_rgba(0,0,0,0.03)] backdrop-blur-[10px]">
            <div class="mx-auto flex w-full max-w-7xl items-center px-6 md:px-12">
                <!-- Logo / Brand -->
                <a class="flex items-center gap-3 no-underline" href="{{ route('front.index') }}">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand to-brand-light text-[1.1rem] font-black text-white shadow-md">
                        S
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="font-bold text-slate-800"
                            style="font-size: 0.875rem; letter-spacing: -0.025em; line-height: 1.2;">PORTFOLIO</span>
                        <span class="uppercase text-slate-400"
                            style="font-size: 9px; font-weight: 700; letter-spacing: 0.1em;">Control Panel</span>
                    </div>
                </a>

                <!-- Mobile Toggle Button -->
                <button class="ml-auto rounded-lg border-0 p-2 text-slate-600 shadow-none lg:hidden" type="button"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"
                    onclick="document.getElementById('navbarSupportedContent').classList.toggle('hidden'); this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') !== 'true')">
                    <i class="bi bi-list text-xl"></i>
                </button>

                <!-- Navigation Links -->
                <div class="hidden w-full lg:ml-auto lg:block lg:w-auto" id="navbarSupportedContent">
                    <ul class="ml-auto flex flex-col gap-1 text-sm font-extrabold lg:flex-row lg:items-center">
                        <li>
                            <a class="block text-slate-500 font-semibold transition-colors duration-200 px-4 py-2 rounded-full hover:text-brand hover:bg-brand/5 {{ request()->routeIs('front.index') ? 'text-brand bg-brand/[0.06]' : '' }}"
                                href="{{ route('front.index') }}">Home</a>
                        </li>
                        <li>
                            <a class="block text-slate-500 font-semibold transition-colors duration-200 px-4 py-2 rounded-full hover:text-brand hover:bg-brand/5 {{ request()->routeIs('front.resume') ? 'text-brand bg-brand/[0.06]' : '' }}"
                                href="{{ route('front.resume') }}">Resume</a>
                        </li>
                        <li>
                            <a class="block text-slate-500 font-semibold transition-colors duration-200 px-4 py-2 rounded-full hover:text-brand hover:bg-brand/5 {{ request()->routeIs('front.projects') ? 'text-brand bg-brand/[0.06]' : '' }}"
                                href="{{ route('front.projects') }}">Projects</a>
                        </li>
                        <li>
                            <a class="block text-slate-500 font-semibold transition-colors duration-200 px-4 py-2 rounded-full hover:text-brand hover:bg-brand/5 {{ request()->routeIs('front.contact') ? 'text-brand bg-brand/[0.06]' : '' }}"
                                href="{{ route('front.contact') }}">Contact</a>
                        </li>

                        @auth
                            <li class="lg:ml-2">
                                <a class="block text-slate-500 font-semibold transition-colors duration-200 px-4 py-2 rounded-full hover:text-brand hover:bg-brand/5 font-bold text-emerald-600"
                                    href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="lg:ml-2">
                                <a class="block text-slate-500 font-semibold transition-colors duration-200 px-4 py-2 rounded-full hover:text-brand hover:bg-brand/5"
                                    href="{{ route('login') }}">Login</a>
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
    <footer class="py-4 mt-auto bg-white border-t border-slate-200/80 text-slate-500">
        <div class="mx-auto flex w-full max-w-7xl px-6 md:px-12">
            <div class="flex w-full flex-col items-center justify-between sm:flex-row">
                <div class="mb-2 sm:mb-0">
                    <div class="m-0 text-sm text-slate-500">Copyright &copy; {{ date('Y') }}
                        <span class="font-bold text-slate-800">{{ $settings['site_name'] ?? env('APP_NAME') }}</span>
                    </div>
                </div>
                <div>
                    <a class="text-sm text-slate-500 no-underline hover:text-brand" href="#!">Privacy</a>
                    <span class="mx-2 text-slate-500">&middot;</span>
                    <a class="text-sm text-slate-500 no-underline hover:text-brand" href="#!">Terms</a>
                    <span class="mx-2 text-slate-500">&middot;</span>
                    <a class="text-sm text-slate-500 no-underline hover:text-brand"
                        href="{{ route('front.contact') }}">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('js')
</body>

</html>
