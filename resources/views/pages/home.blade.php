@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'BEM Transport — safe, reliable and affordable public bus transport. City routes, intercity travel and charter services.')

@section('content')

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-brand-900 pt-16">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(255,255,255,0.12),transparent_60%)]"></div>
        <div class="relative mx-auto grid max-w-7xl gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-28">
            <div data-reveal>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-accent-300 uppercase">
                    <span class="size-1.5 rounded-full bg-accent-400"></span>
                    Public Bus Transport
                </span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Getting you there, <span class="text-accent-400">safely</span> and on time.
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-brand-100">
                    BEM Transport connects your city and beyond with modern buses, affordable fares and schedules you can rely on — every single day.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('services') }}#routes" class="rounded-full bg-accent-500 px-7 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:bg-accent-400">
                        Find Your Route
                    </a>
                    @if (backpack_auth()->guest())
                        <a href="{{ route('backpack.auth.register') }}" class="rounded-full bg-white px-7 py-3 text-sm font-semibold text-brand-800 shadow-lg transition hover:bg-brand-50">
                            Create Bus Account
                        </a>
                    @endif
                    <a href="{{ route('about') }}" class="rounded-full border border-white/30 px-7 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        Learn More
                    </a>
                </div>
            </div>

            {{-- Hero card --}}
            <div class="relative" data-reveal>
                <div class="rounded-2xl bg-white/10 p-8 shadow-2xl ring-1 ring-white/20 backdrop-blur">
                    <h2 class="text-sm font-semibold tracking-wide text-accent-300 uppercase">Why riders choose us</h2>
                    <ul class="mt-6 space-y-5">
                        <li class="flex items-start gap-4">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent-500/20 text-accent-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </span>
                            <div>
                                <p class="font-semibold text-white">Punctual departures</p>
                                <p class="text-sm text-brand-100">Buses that leave and arrive on schedule.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent-500/20 text-accent-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                            </span>
                            <div>
                                <p class="font-semibold text-white">Safety first</p>
                                <p class="text-sm text-brand-100">Trained drivers and regularly inspected fleet.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent-500/20 text-accent-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </span>
                            <div>
                                <p class="font-semibold text-white">Affordable fares</p>
                                <p class="text-sm text-brand-100">Fair pricing with discounts for students &amp; seniors.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats (pre-launch) --}}
    <section class="border-b border-slate-100 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" data-reveal>
            <p class="text-center text-sm font-semibold tracking-wide text-accent-500 uppercase">Launching Soon</p>
            <div class="mt-8 grid grid-cols-2 gap-8 text-center lg:grid-cols-4">
                <div>
                    <p class="text-3xl font-bold text-brand-700">Coming Soon</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Daily Routes</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-brand-700">Coming Soon</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Modern Buses</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-brand-700">Coming Soon</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Riders per Week</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-brand-700">Coming Soon</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">On-time Promise</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Services preview --}}
    <section class="bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Travel your way</h2>
                <p class="mt-4 text-lg text-slate-600">From daily commutes to long-distance trips, we have a service for every journey.</p>
            </div>

            <div class="mt-14 grid gap-8 md:grid-cols-3">
                <div class="group rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg" data-reveal>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z"/></svg>
                    </span>
                    <h3 class="mt-6 text-lg font-semibold text-slate-900">City Routes</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Frequent buses across every major neighbourhood, from early morning to late evening.</p>
                </div>
                <div class="group rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg" data-reveal>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6.75 7.5-3 7.5 3m-15 0v10.5l7.5-3m-7.5-7.5-7.5 3v10.5l7.5-3m0-10.5v10.5m7.5-13.5v10.5l7.5 3V6.75l-7.5-3Z" transform="scale(0.8) translate(3 3)"/></svg>
                    </span>
                    <h3 class="mt-6 text-lg font-semibold text-slate-900">Inter-County Travel</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Comfortable long-distance coaches linking towns and cities at affordable prices.</p>
                </div>
                <div class="group rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg" data-reveal>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/></svg>
                    </span>
                    <h3 class="mt-6 text-lg font-semibold text-slate-900">Charter &amp; Groups</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Hire a bus for schools, events, companies and group trips — with a driver included.</p>
                </div>
                <div class="group rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg" data-reveal>
                    <span class="flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </span>
                    <h3 class="mt-6 text-lg font-semibold text-slate-900">Airport Transfers</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Convenient and reliable transfers to and from the airport.</p>
                </div>
            </div>

            <div class="mt-12 text-center" data-reveal>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800">
                    Explore all services
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Riding with us is easy</h2>
                <p class="mt-4 text-lg text-slate-600">Three simple steps and you're on your way.</p>
            </div>
            <div class="mt-14 grid gap-10 md:grid-cols-3">
                <div class="text-center" data-reveal>
                    <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-brand-700 text-xl font-bold text-white">1</span>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900">Find your route</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Check our routes and timetables to plan your trip.</p>
                </div>
                <div class="text-center" data-reveal>
                    <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-brand-700 text-xl font-bold text-white">2</span>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900">Hop on board</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Pay on board or use your rider pass at any stop.</p>
                </div>
                <div class="text-center" data-reveal>
                    <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-brand-700 text-xl font-bold text-white">3</span>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900">Enjoy the ride</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Sit back and relax — we'll get you there safely.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-brand-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 py-16 text-center sm:px-6 lg:px-8" data-reveal>
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Ready to ride with BEM Transport?</h2>
            <p class="max-w-2xl text-lg text-brand-100">Discover our routes, schedules and services — your next trip starts here.</p>
            <a href="{{ route('services') }}" class="rounded-full bg-accent-500 px-8 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:bg-accent-400">
                See Our Services
            </a>
        </div>
    </section>

@endsection
