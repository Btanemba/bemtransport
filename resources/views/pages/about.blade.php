@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Learn about BEM Transport — our mission, values and the team behind safe, reliable public bus transport.')

@section('content')

    {{-- Page header --}}
    <section class="bg-brand-900 pt-16">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8" data-reveal>
            <p class="text-sm font-semibold tracking-wide text-accent-400 uppercase">About Us</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-white sm:text-5xl">Moving people, connecting communities</h1>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-brand-100">
                BEM Transport exists to make everyday travel simple, safe and affordable for everyone — whether you're commuting to work, heading to school or visiting family across the country.
            </p>
        </div>
    </section>

    {{-- Mission & story --}}
    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-14 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div data-reveal>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Our mission</h2>
                <p class="mt-5 leading-7 text-slate-600">
                    We believe public transport should be something people can depend on. Our mission is to provide bus services that are punctual, comfortable and priced fairly — so that getting around is never a barrier to work, education or opportunity.
                </p>
                <p class="mt-4 leading-7 text-slate-600">
                    Every route we run, every bus we maintain and every driver we train is part of that promise.
                </p>
            </div>
            <div data-reveal>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Our story</h2>
                <p class="mt-5 leading-7 text-slate-600">
                    BEM Transport started with a small fleet and a simple idea: treat passengers the way we'd want to be treated. Word spread, routes grew, and today we carry thousands of riders every week across city and intercity routes.
                </p>
                <p class="mt-4 leading-7 text-slate-600">
                    As we grow, our focus stays the same — safe journeys, honest fares and service with a smile.
                </p>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">What we stand for</h2>
                <p class="mt-4 text-lg text-slate-600">The values that drive every journey.</p>
            </div>

            <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200" data-reveal>
                    <span class="flex size-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                    </span>
                    <h3 class="mt-5 font-semibold text-slate-900">Safety</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Rigorous vehicle inspections and professionally trained drivers on every route.</p>
                </div>
                <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200" data-reveal>
                    <span class="flex size-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </span>
                    <h3 class="mt-5 font-semibold text-slate-900">Reliability</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Timetables you can trust, with real effort put into keeping every departure on time.</p>
                </div>
                <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200" data-reveal>
                    <span class="flex size-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                    </span>
                    <h3 class="mt-5 font-semibold text-slate-900">Community</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">We serve the neighbourhoods we live in, supporting local events and causes.</p>
                </div>
                <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200" data-reveal>
                    <span class="flex size-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/></svg>
                    </span>
                    <h3 class="mt-5 font-semibold text-slate-900">Sustainability</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">A modern, fuel-efficient fleet that reduces congestion and emissions in our cities.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Milestones --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">BEM Transport today</h2>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-8 text-center lg:grid-cols-4" data-reveal>
                <div class="rounded-2xl bg-slate-50 p-8">
                    <p class="text-4xl font-bold text-brand-700" data-counter="0">0</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Buses in our fleet</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-8">
                    <p class="text-4xl font-bold text-brand-700" data-counter="3">0</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Team members</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-8">
                    <p class="text-4xl font-bold text-brand-700" data-counter="0">0</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Routes served daily</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-8">
                    <p class="text-4xl font-bold text-brand-700" data-counter="0">0</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">Riders per year</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-brand-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 py-16 text-center sm:px-6 lg:px-8" data-reveal>
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Come ride with us</h2>
            <p class="max-w-2xl text-lg text-brand-100">Explore our services and find the route that fits your journey.</p>
            <a href="{{ route('services') }}" class="rounded-full bg-accent-500 px-8 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:bg-accent-400">
                View Services
            </a>
        </div>
    </section>

@endsection
