@extends(backpack_view('blank'))

@section('header')
    <section class="container-fluid mb-3" bp-section="page-header">
        <h1 bp-section="page-heading">My Bus Card</h1>
    </section>
@endsection

@push('after_styles')
    <style>
        .bus-card-panel {
            border: 0;
            border-radius: 1.15rem;
            box-shadow: 0 12px 30px rgba(27, 38, 63, .1);
        }

        .bus-card-panel > .card-body {
            padding: clamp(1.15rem, 3vw, 1.75rem);
        }

        .bus-card-request-intro {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.1rem;
            padding: 1.1rem;
            border: 1px solid #e2edf2;
            border-radius: 1rem;
            background: linear-gradient(135deg, #f7fbff, #f0f9f8);
        }

        .bus-card-request-icon,
        .bus-card-fee-icon {
            display: grid;
            flex: 0 0 3rem;
            place-items: center;
            width: 3rem;
            height: 3rem;
            border-radius: .9rem;
            background: #e4f1f5;
            color: #245c76;
            font-size: 1.35rem;
        }

        .bus-card-request-eyebrow,
        .bus-card-fee-label {
            display: block;
            color: #397b7b;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .bus-card-request-intro h2 {
            margin: .2rem 0 .35rem;
            color: #162d4d;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .bus-card-request-intro p {
            margin: 0;
            color: #617286;
            font-size: .9rem;
            line-height: 1.55;
        }

        .bus-card-fee-summary {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            gap: .85rem;
            margin-bottom: 1.25rem;
            padding: .9rem 1rem;
            border: 1px solid #dceee9;
            border-radius: .9rem;
            background: linear-gradient(135deg, #f1faf7, #f3f8fc);
        }

        .bus-card-fee-icon {
            background: #ddf2eb;
            color: #26745e;
        }

        .bus-card-fee-label {
            margin-bottom: .2rem;
            color: #527267;
            letter-spacing: .04em;
        }

        .bus-card-fee-note {
            display: block;
            color: #617286;
            font-size: .82rem;
            line-height: 1.45;
        }

        .bus-card-fee-amount {
            color: #176b59;
            font-size: 1.25rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .bus-card-pending {
            padding: clamp(1.1rem, 3vw, 1.5rem);
            border: 1px solid #e2edf2;
            border-radius: 1rem;
            background: linear-gradient(135deg, #f7fbff, #f0f9f8);
        }

        .bus-card-pending-header {
            display: flex;
            align-items: center;
            gap: .9rem;
        }

        .bus-card-pending-icon {
            display: grid;
            flex: 0 0 3rem;
            place-items: center;
            width: 3rem;
            height: 3rem;
            border-radius: .9rem;
            background: #fff2d6;
            color: #9a650e;
            font-size: 1.3rem;
        }

        .bus-card-pending-title {
            flex: 1;
            min-width: 0;
        }

        .bus-card-pending-eyebrow,
        .bus-card-pickup-label {
            display: block;
            color: #397b7b;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .bus-card-pending h2 {
            margin: .15rem 0 0;
            color: #162d4d;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .bus-card-pending-status {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .75rem;
            border-radius: 999px;
            background: #fff2d6;
            color: #8b5b0b;
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .bus-card-pending-status::before {
            width: .45rem;
            height: .45rem;
            border-radius: 50%;
            background: currentColor;
            content: '';
        }

        .bus-card-pending-copy {
            margin: 1rem 0 0;
            color: #617286;
            font-size: .9rem;
            line-height: 1.55;
        }

        .bus-card-pickup-note {
            display: flex;
            align-items: flex-start;
            gap: .8rem;
            margin-top: 1rem;
            padding: .9rem 1rem;
            border: 1px solid #dceee9;
            border-radius: .9rem;
            background: rgba(255, 255, 255, .8);
        }

        .bus-card-pickup-icon {
            display: grid;
            flex: 0 0 2.4rem;
            place-items: center;
            width: 2.4rem;
            height: 2.4rem;
            border-radius: .75rem;
            background: #ddf2eb;
            color: #26745e;
            font-size: 1.1rem;
        }

        .bus-card-pickup-label {
            margin-bottom: .2rem;
            color: #527267;
            letter-spacing: .04em;
        }

        .bus-card-pickup-note p {
            margin: 0;
            color: #40586b;
            font-size: .86rem;
            line-height: 1.5;
        }

        .bus-card-ticket {
            position: relative;
            overflow: hidden;
            padding: 1.4rem;
            border-radius: 1rem;
            color: #fff;
            background: linear-gradient(135deg, #162d4d 0%, #274a6e 65%, #256e75 100%);
            box-shadow: 0 10px 24px rgba(22, 45, 77, .2);
        }

        .bus-card-ticket::after {
            position: absolute;
            top: -5rem;
            right: -4rem;
            width: 14rem;
            height: 14rem;
            border: 2rem solid rgba(255, 255, 255, .06);
            border-radius: 50%;
            content: '';
            pointer-events: none;
        }

        .bus-card-ticket-header {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .bus-card-ticket-label,
        .bus-card-ticket dt {
            color: #d3e2ec;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .bus-card-ticket h2 {
            margin: .25rem 0 0;
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .bus-card-ticket-header > div {
            min-width: 0;
        }

        .bus-card-status {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            gap: .4rem;
            padding: .35rem .7rem;
            border-radius: 999px;
            background: #d1fae5;
            color: #065f46;
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .bus-card-status::before {
            width: .45rem;
            height: .45rem;
            border-radius: 50%;
            background: currentColor;
            content: '';
        }

        .bus-card-status--reported {
            background: #fee2e2;
            color: #991b1b;
        }

        .bus-card-details {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.1rem 1rem;
            margin: 0;
        }

        .bus-card-details dt {
            margin-bottom: .3rem;
        }

        .bus-card-details dd {
            margin: 0;
            color: #fff;
            font-size: .95rem;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .bus-card-details .bus-card-number {
            font-size: 1.25rem;
            letter-spacing: .04em;
        }

        .bus-card-report {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(100, 116, 139, .2);
        }

        .bus-card-report-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .bus-card-report-summary h3 {
            margin: 0;
            color: #162d4d;
            font-size: 1rem;
            font-weight: 700;
        }

        .bus-card-report-summary p {
            margin: .3rem 0 0;
            color: #617286;
            font-size: .85rem;
            line-height: 1.5;
        }

        .bus-card-report-toggle {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            padding: .65rem 1rem;
            border: 0;
            border-radius: .75rem;
            background: linear-gradient(135deg, #d94b5d, #b8324b);
            box-shadow: 0 5px 12px rgba(184, 50, 75, .2);
            color: #fff;
            font-size: .85rem;
            font-weight: 700;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .bus-card-report-toggle:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(184, 50, 75, .26);
            color: #fff;
        }

        .bus-card-report-toggle:focus-visible {
            outline: 3px solid rgba(184, 50, 75, .35);
            outline-offset: 3px;
        }

        .bus-card-report-panel {
            margin-top: 1rem;
            padding: 1rem;
            border: 1px solid #e2edf2;
            border-radius: .9rem;
            background: #f8fbfd;
        }

        @media (max-width: 480px) {
            .bus-card-request-intro {
                gap: .75rem;
                padding: .9rem;
            }

            .bus-card-request-icon,
            .bus-card-fee-icon {
                flex-basis: 2.6rem;
                width: 2.6rem;
                height: 2.6rem;
            }

            .bus-card-fee-summary {
                grid-template-columns: auto minmax(0, 1fr);
            }

            .bus-card-pending-header {
                flex-wrap: wrap;
                gap: .75rem;
            }

            .bus-card-pending-icon {
                flex-basis: 2.6rem;
                width: 2.6rem;
                height: 2.6rem;
            }

            .bus-card-pending-status {
                margin-left: 3.35rem;
            }

            .bus-card-report-summary {
                align-items: flex-start;
                flex-direction: column;
            }

            .bus-card-fee-amount {
                grid-column: 2;
                font-size: 1.15rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="card bus-card-panel mb-3">
                <div class="card-body">
                    @php($card = $activeCard ?? $reportedCard)
                    @if ($card)
                        <div class="bus-card-ticket">
                            <div class="bus-card-ticket-header">
                                <div>
                                    <div class="bus-card-ticket-label">BEM Transport Liberia Limited</div>
                                    <h2>{{ $person->full_name }}</h2>
                                </div>
                                <span class="bus-card-status {{ $card->status === 'active' ? '' : 'bus-card-status--reported' }}">
                                    <span class="visually-hidden">Status: </span>{{ \App\Models\RfidCard::STATUSES[$card->status] }}
                                </span>
                            </div>
                            <dl class="bus-card-details">
                                <div>
                                    <dt>Card number</dt>
                                    <dd class="bus-card-number">{{ $card->card_number }}</dd>
                                </div>
                                <div>
                                    <dt>Card UID</dt>
                                    <dd>{{ $card->card_uid }}</dd>
                                </div>
                                <div>
                                    <dt>Issued</dt>
                                    <dd>{{ $card->issued_at?->format('j M Y, H:i') ?? '-' }}</dd>
                                </div>
                                @if ($card->status !== 'active' && $card->blocked_at)
                                    <div>
                                        <dt>Reported</dt>
                                        <dd>{{ $card->blocked_at->format('j M Y, H:i') }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                        @if ($activeCard)
                            <div class="bus-card-report">
                                @php($showReportForm = $errors->hasAny(['reason', 'report_note']))
                                <div class="bus-card-report-summary">
                                    <div>
                                        <h3>Report a missing or stolen card</h3>
                                        <p>Your card will be deactivated immediately so nobody else can use it.</p>
                                    </div>
                                    <button id="bus-card-report-toggle" class="bus-card-report-toggle" type="button"
                                        aria-controls="bus-card-report-panel" aria-expanded="{{ $showReportForm ? 'true' : 'false' }}">
                                        <i class="la la-exclamation-triangle" aria-hidden="true"></i>
                                        <span class="bus-card-report-toggle-label">{{ $showReportForm ? 'Close form' : 'Report card' }}</span>
                                    </button>
                                </div>
                                <noscript><div class="alert alert-warning mt-3 mb-0" role="alert">JavaScript is required to report your card.</div></noscript>
                                <div id="bus-card-report-panel" class="bus-card-report-panel" @if (! $showReportForm) hidden @endif>
                                    <form id="bus-card-report-form" method="post" action="{{ route('bus-card.report') }}">
                                        @csrf
                                        <div class="form-group mb-3">
                                            <label for="bus-card-reason">Reason</label>
                                            <select id="bus-card-reason" name="reason" class="form-select @error('reason') is-invalid @enderror" required>
                                                <option value="" disabled @selected(! old('reason'))>Select a reason…</option>
                                                @foreach (\App\Models\CardReport::REASONS as $value => $label)
                                                    <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('reason')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="bus-card-report-note">Note (optional)</label>
                                            <textarea id="bus-card-report-note" name="report_note" class="form-control @error('report_note') is-invalid @enderror"
                                                rows="2" maxlength="1000">{{ old('report_note') }}</textarea>
                                            @error('report_note')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div id="bus-card-report-error" class="alert alert-danger" role="alert" hidden>
                                            The confirmation dialog could not be loaded. Please reload the page and try again.
                                        </div>
                                        <button type="submit" class="btn btn-danger" disabled>
                                            <i class="la la-exclamation-triangle" aria-hidden="true"></i> Confirm report
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                        @if (! $activeCard)
                            <hr>
                        @endif
                    @endif
                    @if (! $activeCard)
                        @if ($hasPendingRequest)
                            <section class="bus-card-pending" aria-labelledby="bus-card-pending-title">
                                <div class="bus-card-pending-header">
                                    <span class="bus-card-pending-icon" aria-hidden="true"><i class="la la-hourglass-half"></i></span>
                                    <div class="bus-card-pending-title">
                                        <span class="bus-card-pending-eyebrow">Application status</span>
                                        <h2 id="bus-card-pending-title">Request pending</h2>
                                    </div>
                                    <span class="bus-card-pending-status">Pending</span>
                                </div>
                                <p class="bus-card-pending-copy">Your request is awaiting review by BEM Transport Liberia Limited. Check Request history for your payment status.</p>
                                <div class="bus-card-pickup-note">
                                    <span class="bus-card-pickup-icon" aria-hidden="true"><i class="la la-map-marker"></i></span>
                                    <div>
                                        <span class="bus-card-pickup-label">Next step</span>
                                        <p>Visit the BEM Transport office to pay the card fee. Once your payment is recorded, your request will be approved and you will receive your bus card.</p>
                                    </div>
                                </div>
                            </section>
                        @else
                            <div class="bus-card-request-intro">
                                <span class="bus-card-request-icon" aria-hidden="true"><i class="la la-id-card"></i></span>
                                <div>
                                    <span class="bus-card-request-eyebrow">{{ $reportedCard ? 'Replacement application' : 'New application' }}</span>
                                    <h2>{{ $reportedCard ? 'Request a replacement card' : 'Request a bus card' }}</h2>
                                    <p>Submit a request and BEM Transport Liberia Limited will allocate a bus card to you.</p>
                                </div>
                            </div>
                            @if ($cardFee)
                                <div class="bus-card-fee-summary">
                                    <span class="bus-card-fee-icon" aria-hidden="true"><i class="la la-wallet"></i></span>
                                    <div>
                                        <span class="bus-card-fee-label">Card fee</span>
                                        <small class="bus-card-fee-note">Pay in cash to BEM Transport staff before your card is assigned.</small>
                                    </div>
                                    <strong class="bus-card-fee-amount">{{ $cardFee->currency }} {{ $cardFee->price }}</strong>
                                </div>
                            @else
                                <div class="alert alert-warning" role="alert">The card fee is unavailable. Please contact an administrator.</div>
                            @endif
                            <form method="post" action="{{ route('bus-card.store') }}">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="bus-card-note">Note (optional)</label>
                                    <textarea id="bus-card-note" name="note" class="form-control @error('note') is-invalid @enderror"
                                        rows="3" maxlength="1000" aria-describedby="bus-card-note-help">{{ old('note') }}</textarea>
                                    <small id="bus-card-note-help" class="form-text text-muted">For example, let us know if you are replacing a lost card.</small>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary" @disabled(! $cardFee)><i class="la la-id-card" aria-hidden="true"></i> Request bus card</button>
                            </form>
                        @endif
                    @endif
                    @php($inlineErrorKeys = $activeCard ? ['reason', 'report_note'] : ($hasPendingRequest ? [] : ['note']))
                    @if ($errors->any() && ! $errors->hasAny($inlineErrorKeys))
                        <div class="alert alert-danger mt-3" role="alert">{{ $errors->first() }}</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h4">Request history</h2>
                    @forelse ($requests as $cardRequest)
                        <div class="border-bottom py-3">
                            <div class="d-flex justify-content-between gap-2">
                                <span>{{ $cardRequest->created_at->format('j M Y, H:i') }}</span>
                                <span class="badge bg-{{ ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$cardRequest->status] }}">
                                    {{ \App\Models\CardRequest::STATUSES[$cardRequest->status] }}
                                </span>
                            </div>
                            @if ($cardRequest->note)
                                <p class="text-break mb-0 mt-2">{{ $cardRequest->note }}</p>
                            @endif
                            @if ($cardRequest->payment_exempt)
                                <p class="mb-0 mt-2">Payment: Exempt (existing request)</p>
                            @elseif ($cardRequest->fee_amount !== null)
                                <p class="mb-0 mt-2">Card fee: {{ $cardRequest->fee_currency }} {{ $cardRequest->fee_amount }}
                                    &mdash; {{ $cardRequest->isPaymentSatisfied() ? 'Paid' : 'Awaiting payment' }}</p>
                            @endif
                            @if ($cardRequest->processed_at)
                                <small class="text-muted">Processed {{ $cardRequest->processed_at->format('j M Y, H:i') }}</small>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No requests yet.</p>
                    @endforelse
                    <div class="mt-3">{{ $requests->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('after_scripts')
    <script>
        const reportToggle = document.getElementById('bus-card-report-toggle');
        const reportPanel = document.getElementById('bus-card-report-panel');

        if (reportToggle && reportPanel) {
            reportToggle.addEventListener('click', function () {
                const shouldExpand = this.getAttribute('aria-expanded') !== 'true';
                this.setAttribute('aria-expanded', String(shouldExpand));
                reportPanel.hidden = !shouldExpand;
                this.querySelector('.bus-card-report-toggle-label').textContent = shouldExpand ? 'Close form' : 'Report card';

                if (shouldExpand) {
                    document.getElementById('bus-card-reason').focus();
                }
            });
        }

        const reportForm = document.getElementById('bus-card-report-form');

        if (reportForm) {
            const reportButton = reportForm.querySelector('button[type="submit"]');
            const reportError = document.getElementById('bus-card-report-error');

            if (typeof swal !== 'function') {
                reportError.hidden = false;
                console.error('The card report confirmation dialog could not be loaded.');
            } else {
                reportButton.disabled = false;
                let confirmationOpen = false;

                reportForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    if (confirmationOpen) return;

                    confirmationOpen = true;
                    swal({
                        title: 'Report your card?',
                        text: 'Your card will be deactivated immediately.',
                        icon: 'warning',
                        buttons: {
                            cancel: 'Cancel',
                            confirm: 'Report card'
                        },
                        dangerMode: true
                    }).then(function (confirmed) {
                        if (confirmed) {
                            reportButton.disabled = true;
                            HTMLFormElement.prototype.submit.call(reportForm);
                        } else {
                            confirmationOpen = false;
                        }
                    }).catch(function (error) {
                        confirmationOpen = false;
                        reportError.hidden = false;
                        console.error('The card report confirmation dialog failed.', error);
                    });
                });
            }
        }
    </script>
@endpush
