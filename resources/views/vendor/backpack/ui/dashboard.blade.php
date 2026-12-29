@extends(backpack_view('blank'))

@php
    $person = backpack_user()?->person;
    $isPassengerDashboard = ! backpack_user()?->hasAdministratorRole()
        && $person
        && $person->isPassenger();

    $pass = null;
    $isUpcomingPass = false;
    $durationLabel = null;
    $activeCard = null;

    if ($isPassengerDashboard) {
        $pass = app(\App\Services\PassengerPassService::class)->getActivePass($person->id);

        if (! $pass) {
            // No pass is active right now; fall back to the next paid pass, if any.
            $pass = $person->passengerPasses()
                ->where('status', \App\Models\PassengerPass::STATUS_PAID)
                ->whereNotNull('starts_at')
                ->where('starts_at', '>', now())
                ->orderBy('starts_at')
                ->first();
            $isUpcomingPass = $pass !== null;
        }

        if ($pass) {
            $pass->loadMissing('passType');
            $activeCard = $person->rfidCards()->where('status', 'active')->first();
            $minutes = (int) $pass->duration_minutes;

            if ($minutes > 0 && $minutes % 1440 === 0) {
                $days = intdiv($minutes, 1440);
                $durationLabel = $days . ' ' . \Illuminate\Support\Str::plural('day', $days);
            } elseif ($minutes > 0 && $minutes % 60 === 0) {
                $hours = intdiv($minutes, 60);
                $durationLabel = $hours . ' ' . \Illuminate\Support\Str::plural('hour', $hours);
            } elseif ($minutes > 0) {
                $durationLabel = $minutes . ' ' . \Illuminate\Support\Str::plural('minute', $minutes);
            }
        }
    } else {
        if (backpack_theme_config('show_getting_started')) {
            $widgets['before_content'][] = [
                'type' => 'view',
                'view' => backpack_view('inc.getting_started'),
            ];
        } else {
            $widgets['before_content'][] = [
                'type' => 'jumbotron',
                'heading' => trans('backpack::base.welcome'),
                'heading_class' => 'display-3 ' . (backpack_theme_config('layout') === 'horizontal_overlap' ? ' text-white' : ''),
                'content' => trans('backpack::base.use_sidebar'),
                'content_class' => backpack_theme_config('layout') === 'horizontal_overlap' ? 'text-white' : '',
                'button_link' => backpack_url('logout'),
                'button_text' => trans('backpack::base.logout'),
            ];
        }
    }
@endphp

@if ($isPassengerDashboard)
    @push('after_styles')
        <style>
            .travel-pass-wrap {
                position: relative;
                max-width: 420px;
            }

            .travel-pass {
                position: relative;
                z-index: 1;
                overflow: hidden;
                padding: 1.6rem 1.75rem 1.4rem;
                border-radius: 1.25rem;
                color: #e8f1fb;
                background: #0d2137;
                box-shadow: 0 16px 36px rgba(13, 33, 55, .35);
            }

            .travel-pass::before,
            .travel-pass::after {
                position: absolute;
                border: 1px solid rgba(232, 241, 251, .12);
                border-radius: 50%;
                content: '';
                pointer-events: none;
            }

            .travel-pass::before {
                top: 4.5rem;
                right: -9rem;
                width: 22rem;
                height: 9rem;
            }

            .travel-pass::after {
                top: 5.75rem;
                right: -9rem;
                width: 22rem;
                height: 9rem;
            }

            .travel-pass > * {
                position: relative;
                z-index: 1;
            }

            /* The lines run BEHIND the card: they sit under it and extend past
               its edges, so only the tips peeking out are visible while they
               sweep sideways across the card. */
            .travel-pass-scan {
                position: absolute;
                top: -20px;
                bottom: -56px;
                left: -2px;
                width: 2px;
                z-index: 0;
                background: linear-gradient(180deg, rgba(74, 222, 128, .9), rgba(45, 212, 191, .7), rgba(74, 222, 128, .9));
                box-shadow: 0 0 10px 1px rgba(74, 222, 128, .55);
                border-radius: 999px;
                animation: travel-pass-scan-v 4.5s ease-in-out infinite;
            }

            .travel-pass-scan--2 {
                animation-delay: 1.5s;
            }

            .travel-pass-scan--3 {
                animation-delay: 3s;
            }

            @keyframes travel-pass-scan-v {
                0% {
                    left: -2px;
                    opacity: 0;
                }

                10% {
                    opacity: 1;
                }

                90% {
                    opacity: 1;
                }

                100% {
                    left: 100%;
                    opacity: 0;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .travel-pass-scan {
                    display: none;
                }
            }

            .travel-pass-brand {
                display: flex;
                align-items: center;
                gap: .85rem;
                margin-bottom: 1.5rem;
            }

            .travel-pass-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                width: 2.75rem;
                height: 2.75rem;
                border-radius: .75rem;
                background: #fff;
                color: #0d2137;
                font-size: 1.5rem;
            }

            .travel-pass-brand-name {
                color: #fff;
                font-size: 1.15rem;
                font-weight: 800;
                letter-spacing: .02em;
            }

            .travel-pass-brand-sub {
                color: #9fc3e8;
                font-size: .68rem;
                font-weight: 600;
                letter-spacing: .12em;
                text-transform: uppercase;
            }

            .travel-pass-contactless {
                margin-left: auto;
                color: #9fc3e8;
                font-size: 1.4rem;
                transform: rotate(90deg);
            }

            .travel-pass-label {
                color: #9fc3e8;
                font-size: .68rem;
                font-weight: 700;
                letter-spacing: .3em;
                text-transform: uppercase;
            }

            .travel-pass-type {
                margin: .2rem 0 .15rem;
                color: #fff;
                font-size: 1.9rem;
                font-weight: 800;
                letter-spacing: .01em;
                line-height: 1.15;
                text-transform: uppercase;
                overflow-wrap: anywhere;
            }

            .travel-pass-type-sub {
                color: #bcd5ee;
                font-size: .85rem;
            }

            .travel-pass-field-label {
                margin-bottom: .2rem;
                color: #7ea9d4;
                font-size: .68rem;
                font-weight: 700;
                letter-spacing: .12em;
                text-transform: uppercase;
            }

            .travel-pass-passenger {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                margin-top: 1.4rem;
            }

            .travel-pass-passenger-name {
                color: #fff;
                font-size: 1.15rem;
                font-weight: 700;
                overflow-wrap: anywhere;
            }

            .travel-pass-badge {
                display: inline-flex;
                align-items: center;
                flex-shrink: 0;
                gap: .35rem;
                padding: .3rem .75rem;
                border-radius: 999px;
                background: rgba(34, 197, 94, .18);
                color: #4ade80;
                font-size: .72rem;
                font-weight: 700;
                letter-spacing: .05em;
                white-space: nowrap;
            }

            .travel-pass-badge--upcoming {
                background: rgba(250, 204, 21, .16);
                color: #fbbf24;
            }

            .travel-pass-validity {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1rem;
                margin-top: 1.2rem;
            }

            .travel-pass-validity-value {
                color: #fff;
                font-size: 1rem;
                font-weight: 700;
                text-transform: uppercase;
            }

            .travel-pass-panel {
                margin-top: 1.3rem;
                padding: 1rem 1.15rem;
                border-radius: .85rem;
                background: rgba(158, 197, 236, .12);
            }

            .travel-pass-number-row {
                display: flex;
                align-items: center;
                gap: .75rem;
            }

            .travel-pass-number-row .la {
                color: #9fc3e8;
                font-size: 1.4rem;
            }

            .travel-pass-number {
                color: #fff;
                font-size: 1.15rem;
                font-weight: 700;
                letter-spacing: .05em;
            }

            .travel-pass-payment {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                margin-top: .9rem;
                padding-top: .9rem;
                border-top: 1px solid rgba(158, 197, 236, .18);
            }

            .travel-pass-payment-label {
                color: #bcd5ee;
                font-size: .85rem;
            }

            .travel-pass-payment-value {
                color: #4ade80;
                font-size: .9rem;
                font-weight: 700;
                white-space: nowrap;
            }

            .travel-pass-note {
                margin-top: 1.1rem;
                color: #9fc3e8;
                font-size: .78rem;
                text-align: center;
            }

            .travel-pass-footer {
                margin-top: 1rem;
                padding-top: .9rem;
                border-top: 1px solid rgba(158, 197, 236, .18);
                color: #e8f1fb;
                font-size: .8rem;
                text-align: center;
            }

            .travel-pass-empty {
                max-width: 420px;
                border: 0;
                border-radius: 1.25rem;
                box-shadow: 0 12px 30px rgba(27, 38, 63, .1);
            }
        </style>
    @endpush

    @section('content')
        <div class="row">
            <div class="col-12">
                @if ($pass)
                    <div class="travel-pass-wrap mb-3">
                        @unless ($isUpcomingPass)
                            <div class="travel-pass-scan" aria-hidden="true"></div>
                            <div class="travel-pass-scan travel-pass-scan--2" aria-hidden="true"></div>
                            <div class="travel-pass-scan travel-pass-scan--3" aria-hidden="true"></div>
                        @endunless
                        <div class="travel-pass">
                            <div class="travel-pass-brand">
                            <span class="travel-pass-logo"><i class="la la-bus" aria-hidden="true"></i></span>
                            <span>
                                <span class="travel-pass-brand-name d-block">BEM TRANSPORT</span>
                                <span class="travel-pass-brand-sub d-block">Liberia Limited</span>
                            </span>
                            <i class="la la-wifi travel-pass-contactless" aria-hidden="true"></i>
                        </div>

                        <div class="travel-pass-label">Digital travel pass</div>
                        <div class="travel-pass-type">{{ $pass->passType?->name ?? 'Travel pass' }}</div>
                        @if ($durationLabel)
                            <div class="travel-pass-type-sub">Unlimited travel &middot; {{ $durationLabel }}</div>
                        @endif
                        <div class="travel-pass-type-sub">Coverage: {{ $pass->coverage_label }}</div>
                        @if (isset(\App\Models\PassType::COVERAGE_DESCRIPTIONS[$pass->coverage]))
                            <div class="travel-pass-type-sub">{{ \App\Models\PassType::COVERAGE_DESCRIPTIONS[$pass->coverage] }}</div>
                        @endif

                        <div class="travel-pass-passenger">
                            <div>
                                <div class="travel-pass-field-label">Passenger</div>
                                <div class="travel-pass-passenger-name">{{ $person->full_name }}</div>
                            </div>
                            @if ($isUpcomingPass)
                                <span class="travel-pass-badge travel-pass-badge--upcoming">
                                    <i class="la la-clock" aria-hidden="true"></i> UPCOMING
                                </span>
                            @else
                                <span class="travel-pass-badge">
                                    <i class="la la-check-circle" aria-hidden="true"></i> ACTIVE
                                </span>
                            @endif
                        </div>

                        <div class="travel-pass-validity">
                            <div>
                                <div class="travel-pass-field-label">Valid from</div>
                                <div class="travel-pass-validity-value">{{ $pass->starts_at->format('d M Y') }}</div>
                            </div>
                            <div>
                                <div class="travel-pass-field-label">Valid until</div>
                                <div class="travel-pass-validity-value">{{ $pass->expires_at->format('d M Y') }}</div>
                            </div>
                        </div>

                        <div class="travel-pass-panel">
                            <div class="travel-pass-number-row">
                                <i class="la la-credit-card" aria-hidden="true"></i>
                                <div>
                                    <div class="travel-pass-field-label">{{ $activeCard ? 'Card number' : 'Pass number' }}</div>
                                    <div class="travel-pass-number">{{ $activeCard?->card_number ?? 'BEM-' . str_pad((string) $pass->id, 8, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                            <div class="travel-pass-payment">
                                <span class="travel-pass-payment-label">Payment status</span>
                                <span class="travel-pass-payment-value">
                                    <i class="la la-check-circle" aria-hidden="true"></i>
                                    Paid &middot; {{ $pass->currency }} {{ number_format((float) $pass->amount, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="travel-pass-note">
                            <i class="la la-check-circle" aria-hidden="true"></i>
                            Valid with registered BEM transport card
                        </div>

                        <div class="travel-pass-footer">Your journey. Our commitment.</div>
                        </div>
                    </div>
                @else
                    <div class="card travel-pass-empty mb-3">
                        <div class="card-body">
                            <h2 class="h4">No active bus pass</h2>
                            <p class="text-muted">You don't have an active travel pass right now. Check the available
                                pass options and pay BEM Transport staff to activate one.</p>
                            <a href="{{ route('fees') }}" class="btn btn-primary">
                                <i class="la la-ticket-alt" aria-hidden="true"></i> View pass options
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endsection
@else
    @section('content')
    @endsection
@endif
