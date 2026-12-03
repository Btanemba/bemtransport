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
                                <h3 class="h6">Report card missing or stolen</h3>
                                <p class="text-muted small mb-2">Your card will be deactivated immediately so nobody else can use it.</p>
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
                                    <noscript><div class="alert alert-danger" role="alert">JavaScript is required to report your card.</div></noscript>
                                    <button type="submit" class="btn btn-danger" disabled>
                                        <i class="la la-exclamation-triangle" aria-hidden="true"></i> Report missing/stolen
                                    </button>
                                </form>
                            </div>
                        @endif
                        @if (! $activeCard)
                            <hr>
                        @endif
                    @endif
                    @if (! $activeCard)
                        @if ($hasPendingRequest)
                            <h2 class="h4">Request pending</h2>
                            <p class="mb-0">Your bus card request is awaiting review by BEM Transport Liberia Limited. See your payment status in the request history.</p>
                        @else
                            <h2 class="h4">{{ $reportedCard ? 'Request a replacement card' : 'Request a bus card' }}</h2>
                            <p>Submit a request and BEM Transport Liberia Limited will allocate a bus card to you.</p>
                            @if ($cardFee)
                                <p><strong>Card fee: {{ $cardFee->currency }} {{ $cardFee->price }}</strong><br>
                                    Pay in cash to BEM Transport staff before your card is assigned.</p>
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
