@extends('layouts.app')

@section('title', 'Fees')
@section('meta_description', 'View BEM Transport pass types and prices.')

@section('content')
    <style>
        .fees-list {
            background: #fff;
            padding: 4rem 1rem;
        }

        .fees-list__container {
            width: 100%;
            max-width: 64rem;
            margin: 0 auto;
        }

        .fees-list__header {
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .fees-list__eyebrow {
            color: #184b89;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .fees-list__title {
            margin-top: 0.5rem;
            color: #0f172a;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .fees-list__item {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.75rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .fees-list__details {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .fees-list__name,
        .fees-list__price {
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .fees-list__duration {
            margin-top: 0.25rem;
            color: #184b89;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .fees-list__description {
            max-width: 42rem;
            margin-top: 0.75rem;
            color: #475569;
            line-height: 1.75;
            white-space: pre-line;
        }

        .fees-list__empty {
            padding: 2.5rem 0;
            color: #475569;
        }

        @media (min-width: 640px) {
            .fees-list {
                padding: 5rem 1.5rem;
            }

            .fees-list__item {
                flex-direction: row;
                align-items: flex-start;
                justify-content: space-between;
                gap: 2rem;
            }

            .fees-list__price {
                flex-shrink: 0;
            }
        }
    </style>

    <section class="bg-brand-900 pt-16">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase text-accent-400">BEM Transport</p>
            <h1 class="mt-3 text-4xl font-bold text-white sm:text-5xl">Pass fees</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-brand-100">Explore our available travel passes and their prices.</p>
            <p class="mt-3 max-w-2xl text-lg leading-8 text-brand-100">Bus passes allow you to travel on all BEM Transport buses for the duration of your pass.</p>
        </div>
    </section>

    <section class="fees-list">
        <div class="fees-list__container">
            <div class="fees-list__header">
                <div>
                    <p class="fees-list__eyebrow">Travel passes</p>
                    <h2 class="fees-list__title">Available pass types</h2>
                </div>
            </div>

            @forelse ($passTypes as $passType)
                <article class="fees-list__item">
                    <div class="fees-list__details">
                        <h3 class="fees-list__name">{{ $passType->name }}</h3>
                        <p class="fees-list__duration">{{ $passType->duration_hours }} {{ $passType->duration_hours === 1 ? 'hour' : 'hours' }}</p>
                        @if ($passType->description)
                            <p class="fees-list__description">{{ $passType->description }}</p>
                        @endif
                    </div>
                    <p class="fees-list__price">{{ $passType->currency }} {{ number_format((float) $passType->price, 2) }}</p>
                </article>
            @empty
                <p class="fees-list__empty">There are no pass types available at the moment.</p>
            @endforelse
        </div>
    </section>
@endsection
