<header id="site-header" class="fixed inset-x-0 top-0 z-50 bg-white/90 backdrop-blur transition-shadow duration-300">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="flex size-9 items-center justify-center rounded-lg bg-brand-700 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                    <path d="M12 2c-4.42 0-8 .5-8 4v10c0 .88.39 1.67 1 2.22V20a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1h8v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1.78c.61-.55 1-1.34 1-2.22V6c0-3.5-3.58-4-8-4Zm-5.5 14a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3ZM18 10H6V6h12v4Z"/>
                </svg>
            </span>
            <span class="text-lg font-bold tracking-tight text-slate-900">BEM <span class="text-brand-700">Transport</span></span>
        </a>

        {{-- Desktop menu --}}
        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route('home') }}" class="text-sm font-medium transition-colors hover:text-brand-700 {{ request()->routeIs('home') ? 'text-brand-700' : 'text-slate-600' }}">Home</a>
            <a href="{{ route('about') }}" class="text-sm font-medium transition-colors hover:text-brand-700 {{ request()->routeIs('about') ? 'text-brand-700' : 'text-slate-600' }}">About</a>
            <a href="{{ route('jobs') }}" class="text-sm font-medium transition-colors hover:text-brand-700 {{ request()->routeIs('jobs') ? 'text-brand-700' : 'text-slate-600' }}">Jobs</a>
            <details class="group relative">
                <summary class="flex cursor-pointer list-none items-center gap-1 text-sm font-medium transition-colors hover:text-brand-700 {{ request()->routeIs('services', 'fees') ? 'text-brand-700' : 'text-slate-600' }}">
                    Travel <span aria-hidden="true" class="text-xs transition-transform group-open:rotate-180">&#9662;</span>
                </summary>
                <div class="absolute right-0 top-full z-50 w-48 pt-3">
                    <div class="rounded-lg border border-slate-200 bg-white p-2 shadow-lg">
                        <a href="{{ route('services') }}" class="block rounded-md px-3 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700" @if(request()->routeIs('services')) aria-current="page" @endif>Services</a>
                        <a href="{{ route('fees') }}" class="block rounded-md px-3 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700" @if(request()->routeIs('fees')) aria-current="page" @endif>Fees</a>
                    </div>
                </div>
            </details>
            <a href="{{ route('services') }}#routes" class="rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">View Routes</a>
            @if (backpack_auth()->guest())
                <a href="{{ route('backpack.auth.register') }}" class="rounded-full bg-accent-500 px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-accent-400">Create Bus Account</a>
                <a href="{{ backpack_url('login') }}" class="rounded-full border border-brand-700 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">Member Portal</a>
            @else
                <a href="{{ route('backpack.dashboard') }}" class="rounded-full border border-brand-700 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-50">Dashboard</a>
            @endif
        </div>

        {{-- Mobile menu button --}}
        <button id="menu-toggle" type="button" class="inline-flex items-center justify-center rounded-md p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle navigation menu">
            <svg id="icon-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
            <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="hidden size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
        </button>
    </nav>

    {{-- Mobile menu --}}
    <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white md:hidden">
        <div class="space-y-1 px-4 py-4">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->routeIs('home') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Home</a>
            <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->routeIs('about') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">About</a>
            <a href="{{ route('jobs') }}" class="block rounded-lg px-3 py-2 text-base font-medium {{ request()->routeIs('jobs') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Jobs</a>
            <details class="group" @if(request()->routeIs('services', 'fees')) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-base font-medium {{ request()->routeIs('services', 'fees') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    Travel <span aria-hidden="true" class="text-xs transition-transform group-open:rotate-180">&#9662;</span>
                </summary>
                <div class="ml-3 border-l border-slate-200 py-1 pl-3">
                    <a href="{{ route('services') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" @if(request()->routeIs('services')) aria-current="page" @endif>Our Services</a>
                    <a href="{{ route('fees') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" @if(request()->routeIs('fees')) aria-current="page" @endif>Fees</a>
                </div>
            </details>
            <a href="{{ route('services') }}#routes" class="mt-2 block rounded-lg bg-brand-700 px-3 py-2 text-center text-base font-semibold text-white">View Routes</a>
            @if (backpack_auth()->guest())
                <a href="{{ route('backpack.auth.register') }}" class="mt-2 block rounded-lg bg-accent-500 px-3 py-2 text-center text-base font-semibold text-slate-900">Create Bus Account</a>
                <a href="{{ backpack_url('login') }}" class="mt-2 block rounded-lg border border-brand-700 px-3 py-2 text-center text-base font-semibold text-brand-700">Member Portal</a>
            @else
                <a href="{{ route('backpack.dashboard') }}" class="mt-2 block rounded-lg border border-brand-700 px-3 py-2 text-center text-base font-semibold text-brand-700">Dashboard</a>
            @endif
        </div>
    </div>
</header>
