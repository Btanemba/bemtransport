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

    {{-- Routes --}}
    <style>
        .public-routes-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; }
        .public-route-card { min-width: 0; }
        .public-route-stops { margin-top: 1.25rem; }
        .public-route-stop { position: relative; padding: 0 0 1.25rem 1.5rem; overflow-wrap: anywhere; }
        .public-route-stop:last-child { padding-bottom: 0; }
        .public-route-stop__marker { position: absolute; top: .5rem; left: 0; width: .5rem; height: .5rem; border-radius: 50%; }
        .public-route-stop:not(:last-child)::after { position: absolute; top: 1.05rem; bottom: .28rem; left: .22rem; border-left: 1px solid #184b89; content: ''; }
        .public-route-stop:not(:last-child)::before { position: absolute; bottom: .28rem; left: .08rem; width: .35rem; height: .35rem; border-right: 1px solid #184b89; border-bottom: 1px solid #184b89; transform: rotate(45deg); content: ''; }
        @media (min-width: 768px) {
            .public-routes-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>
    <section id="routes" class="scroll-mt-20 bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Our routes</h2>
                <p class="mt-4 text-lg text-slate-600">Explore the stops along each journey.</p>
            </div>

            <div class="public-routes-grid mx-auto mt-12 max-w-7xl">
                @forelse ($transportRoutes as $transportRoute)
                    <article class="public-route-card rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3">
                            @if ($transportRoute->code)
                                <span class="rounded bg-brand-50 px-3 py-1 text-sm font-semibold text-brand-700">{{ $transportRoute->code }}</span>
                            @endif
                            <h3 class="break-words text-xl font-bold text-slate-900">{{ $transportRoute->name }}</h3>
                            <span class="rounded bg-brand-50 px-3 py-1 text-sm font-semibold text-brand-700">Coverage: {{ $transportRoute->coverage_label }}</span>
                        </div>
                        <ol class="public-route-stops" aria-label="Stops for {{ $transportRoute->name }}">
                            @foreach ($transportRoute->routeStops as $routeStop)
                                <li class="public-route-stop text-slate-700">
                                    <span class="public-route-stop__marker {{ $loop->first || $loop->last ? 'bg-brand-700' : 'bg-slate-400' }}" aria-hidden="true"></span>
                                    <span class="min-w-0 break-words">{{ $routeStop->stop->name }}@if ($loop->first) <span class="text-sm text-slate-500">(Start)</span>@elseif ($loop->last) <span class="text-sm text-slate-500">(Destination)</span>@endif</span>
                                </li>
                            @endforeach
                        </ol>
                        <div class="mt-6 border-t border-slate-200 pt-4">
                            @php
                                $stopOffsets = $transportRoute->stop_offsets;
                                $hasOffsets = collect($stopOffsets)->slice(1)->contains(fn ($offset) => $offset !== null);
                            @endphp
                            <h4 class="text-sm font-semibold text-slate-900">{{ $hasOffsets ? 'Departure times at each stop' : 'Departures from start' }}</h4>
                            @foreach (['mon_sat' => 'Monday–Saturday', 'sunday' => 'Sunday'] as $dayGroup => $periodLabel)
                                @php $departures = $transportRoute->departures->where('day_group', $dayGroup); @endphp
                                @if (! $hasOffsets)
                                    <p class="mt-2 text-sm text-slate-600">
                                        <span class="font-semibold text-slate-900">{{ $periodLabel }}:</span>
                                        @if ($departures->isEmpty())
                                            Schedule not available
                                        @elseif ($departures->first()->departure_time === null)
                                            No service
                                        @else
                                            {{ $departures->map(fn ($departure) => substr($departure->departure_time, 0, 5))->implode(', ') }}
                                        @endif
                                    </p>
                                @else
                                    <p class="mt-3 text-sm font-semibold text-slate-900">{{ $periodLabel }}</p>
                                    @if ($departures->isEmpty())
                                        <p class="mt-1 text-sm text-slate-600">Schedule not available</p>
                                    @elseif ($departures->first()->departure_time === null)
                                        <p class="mt-1 text-sm text-slate-600">No service</p>
                                    @else
                                        @php $departureTimes = $departures->pluck('departure_time')->map(fn ($time) => substr($time, 0, 5))->values(); @endphp
                                        <div class="mt-2 overflow-x-auto">
                                            <table class="w-full min-w-max text-left text-sm">
                                                <caption class="sr-only">{{ $periodLabel }} departure times at each stop of {{ $transportRoute->name }}</caption>
                                                <thead class="sr-only">
                                                    <tr>
                                                        <th scope="col">Stop</th>
                                                        @foreach ($departureTimes as $departureTime)
                                                            <th scope="col">Departure {{ $loop->iteration }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-100">
                                                    @foreach ($transportRoute->routeStops->values() as $stopIndex => $routeStop)
                                                        <tr>
                                                            <th scope="row" class="max-w-48 break-words py-1.5 pr-4 font-medium text-slate-700">{{ $routeStop->stop->name }}</th>
                                                            @foreach ($departureTimes as $departureTime)
                                                                <td class="px-3 py-1.5 text-right tabular-nums text-slate-600">
                                                                    {{ $stopOffsets[$stopIndex] === null ? '—' : \Carbon\Carbon::createFromFormat('H:i', $departureTime)->addMinutes($stopOffsets[$stopIndex])->format('H:i') }}
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </article>
                @empty
                    <p class="py-8 text-center text-slate-600" style="grid-column: 1 / -1">There are no routes available at the moment.</p>
                @endforelse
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
