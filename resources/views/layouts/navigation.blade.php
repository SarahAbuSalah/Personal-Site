<nav x-data="{ open: false }"
    class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 shadow-[0_4px_20px_-2px_rgba(0,0,0,0.03)] backdrop-blur-[10px]">
    <div class="mx-auto flex w-full max-w-7xl items-center px-6 md:px-12 py-3">
        <!-- Logo / Brand -->
        <a class="flex items-center gap-3 no-underline" href="{{ route('front.index') }}">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl text-[1.1rem] font-black text-white shadow-md"
                style="background: linear-gradient(135deg, #8c4161 0%, #b86287 100%);">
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

        <!-- Navigation Links & User Dropdown Wrapper -->
        <div class="hidden w-full lg:ml-auto lg:flex lg:items-center lg:justify-end lg:w-auto gap-3"
            id="navbarSupportedContent">
            <!-- Navigation Links -->
            <ul class="flex flex-col gap-1 text-sm font-extrabold lg:flex-row lg:items-center">
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('dashboard') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('experiences.*') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('experiences.index') }}">Experiences</a>
                </li>
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('education.*') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('education.index') }}">Education</a>
                </li>
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('skills.*') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('skills.index') }}">Skills</a>
                </li>
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('languages.*') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('languages.index') }}">Languages</a>
                </li>
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('projects.*') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('projects.index') }}">Projects</a>
                </li>
                <li>
                    <a class="block font-semibold transition-colors duration-200 px-4 py-2 rounded-full {{ request()->routeIs('messages.*') ? 'text-brand bg-brand/[0.06]' : 'text-slate-500 hover:text-brand hover:bg-brand/5' }}"
                        href="{{ route('messages.index') }}">Message</a>
                </li>
            </ul>

            <!-- Settings / User Dropdown -->
            <div class="hidden sm:flex sm:items-center lg:ms-2">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-4 py-2 border border-slate-200 text-sm font-semibold rounded-full text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition ease-in-out duration-150 shadow-2xs">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('settings')">
                            {{ __('Settings') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <!-- Hamburger (Mobile) -->
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-xl text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Responsive Navigation Menu (Mobile) -->
        <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-white border-b border-slate-200">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('experiences.index')" :active="request()->routeIs('experiences.index')">
                    {{ __('Experiences') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('education.index')" :active="request()->routeIs('education.index')">
                    {{ __('Education') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('skills.index')" :active="request()->routeIs('skills.index')">
                    {{ __('Skills') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('languages.index')" :active="request()->routeIs('languages.index')">
                    {{ __('Languages') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.index')">
                    {{ __('Projects') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')">
                    {{ __('Message') }}
                </x-responsive-nav-link>
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-slate-200">
                <div class="px-4">
                    <div class="font-medium text-base text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Settings Link for Mobile -->
                    <x-responsive-nav-link :href="route('settings')">
                        {{ __('Settings') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
</nav>
