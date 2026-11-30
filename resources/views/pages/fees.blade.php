@extends('layouts.app')

@section('title', 'Fees')
@section('meta_description', 'View BEM Transport pass types and prices.')

@section('content')
    <section class="bg-brand-900 pt-16">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase text-accent-400">BEM Transport</p>
            <h1 class="mt-3 text-4xl font-bold text-white sm:text-5xl">Pass fees</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-brand-100">Explore our available travel passes and their prices.</p>
            <p class="mt-3 max-w-2xl text-lg leading-8 text-brand-100">Bus passes allow you to travel on all BEM Transport buses for the duration of your pass.</p>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
                <div>
                    <p class="text-sm font-semibold uppercase text-brand-700">Travel passes</p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-900">Available pass types</h2>
                </div>
            </div>

            @forelse ($passTypes as $passType)
                <article class="flex flex-col gap-4 border-b border-slate-200 py-7 sm:flex-row sm:items-start sm:justify-between sm:gap-8">
                    <div class="min-w-0">
                        <h3 class="break-words text-xl font-semibold text-slate-900">{{ $passType->name }}</h3>
                        <p class="mt-1 text-sm font-medium text-brand-700">{{ $passType->duration_hours }} {{ $passType->duration_hours === 1 ? 'hour' : 'hours' }}</p>
                        @if ($passType->description)
                            <p class="mt-3 max-w-2xl whitespace-pre-line break-words leading-7 text-slate-600">{{ $passType->description }}</p>
                        @endif
                    </div>
                    <p class="shrink-0 text-xl font-bold text-slate-900">{{ $passType->currency }} {{ number_format((float) $passType->price, 2) }}</p>
                </article>
            @empty
                <p class="py-10 text-slate-600">There are no pass types available at the moment.</p>
            @endforelse
        </div>
    </section>
@endsection
