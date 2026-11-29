@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'BEM Transport services — city routes, intercity coaches, charter hire and rider passes. View routes, schedules and fares.')

@section('content')

    {{-- Page header --}}
    <section class="bg-brand-900 pt-16">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8" data-reveal>
            <p class="text-sm font-semibold tracking-wide text-accent-400 uppercase">Our Services</p>
            <h1 class="mt-3 text-4xl font-bold tracking-tight text-white sm:text-5xl">A service for every journey</h1>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-brand-100">
                From quick trips across town to long-distance travel and private hire — here's everything BEM Transport offers.
            </p>
        </div>
    </section>

    {{-- Services grid --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-2">
                <div class="flex gap-6 rounded-2xl p-8 ring-1 ring-slate-200 transition hover:shadow-lg" data-reveal>
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-7"><path d="M12 2c-4.42 0-8 .5-8 4v10c0 .88.39 1.67 1 2.22V20a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1h8v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1.78c.61-.55 1-1.34 1-2.22V6c0-3.5-3.58-4-8-4Zm-5.5 14a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3ZM18 10H6V6h12v4Z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">City Routes</h2>
                        <p class="mt-2 leading-7 text-slate-600">High-frequency buses covering all major neighbourhoods, business districts and markets. First bus at 05:30, last bus at 22:30, seven days a week.</p>
                    </div>
                </div>

                <div class="flex gap-6 rounded-2xl p-8 ring-1 ring-slate-200 transition hover:shadow-lg" data-reveal>
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Inter-County Travel</h2>
                        <p class="mt-2 leading-7 text-slate-600">Comfortable coaches with reclining seats connecting major towns and cities. Multiple departures daily with luggage space included in your fare.</p>
                    </div>
                </div>

                <div class="flex gap-6 rounded-2xl p-8 ring-1 ring-slate-200 transition hover:shadow-lg" data-reveal>
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Charter &amp; Group Hire</h2>
                        <p class="mt-2 leading-7 text-slate-600">Private bus hire for schools, weddings, company outings and events. Professional driver included, flexible pickup and drop-off points.</p>
                    </div>
                </div>

                <div class="flex gap-6 rounded-2xl p-8 ring-1 ring-slate-200 transition hover:shadow-lg" data-reveal>
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-brand-700 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Rider Passes</h2>
                        <p class="mt-2 leading-7 text-slate-600">Weekly and monthly passes with unlimited rides, plus discounted fares for students, seniors and children under 12.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Routes & schedules --}}
    <section id="routes" class="scroll-mt-20 bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Routes &amp; schedules</h2>
                <p class="mt-4 text-lg text-slate-600">We're putting the finishing touches on our first routes and timetables.</p>
            </div>

            <div class="mx-auto mt-12 max-w-3xl rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-slate-200" data-reveal>
                <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-brand-50 text-brand-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </span>
                <h3 class="mt-6 text-2xl font-bold text-slate-900">Coming Soon</h3>
                <p class="mx-auto mt-3 max-w-md text-slate-600">
                    Our routes and schedules will be published here as soon as we launch. Check back soon, or reach out and we'll let you know the moment they're live.
                </p>
                <a href="mailto:info@bemtransport.com" class="mt-8 inline-block rounded-full bg-brand-700 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">
                    Get Notified
                </a>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Frequently asked questions</h2>
            </div>

            <div class="mt-12 divide-y divide-slate-200 rounded-2xl ring-1 ring-slate-200" data-reveal>
                <details class="group px-6 py-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-slate-900">
                        How do I pay for my ride?
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 text-brand-700 transition group-open:rotate-180"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Buying the Bus Card from our Office allows you to pay for weekly/monthly rider. Passes are available at the main terminal and selected agents.</p>
                </details>
                <details class="group px-6 py-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-slate-900">
                        Are there discounts for students and seniors?
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 text-brand-700 transition group-open:rotate-180"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Yes — students and seniors ride at a reduced fare with a valid ID, and children under 12 travel at half price.</p>
                </details>
                <details class="group px-6 py-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-slate-900">
                        Can I bring luggage on intercity coaches?
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 text-brand-700 transition group-open:rotate-180"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Each inter-county ticket includes one large bag in the luggage hold plus a carry-on. Extra luggage can be added for a small fee.</p>
                </details>
                <details class="group px-6 py-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-slate-900">
                        How do I book a charter bus?
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 text-brand-700 transition group-open:rotate-180"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </summary>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Contact us by phone or email with your date, group size and destination, and we'll send you a quote within one business day.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-brand-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 py-16 text-center sm:px-6 lg:px-8" data-reveal>
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Questions about a route or booking?</h2>
            <p class="max-w-2xl text-lg text-brand-100">Our team is happy to help — reach us by phone or email any day of the week.</p>
            <a href="mailto:info@bemtransport.com" class="rounded-full bg-accent-500 px-8 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:bg-accent-400">
                Contact Us
            </a>
        </div>
    </section>

@endsection
