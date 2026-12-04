@extends(backpack_view('blank'))

@php
    $decisions = [
        'pending' => ['la-clock', 'Keep this application in the review queue.'],
        'approved' => ['la-check-circle', 'Allow access to passenger services.'],
        'more_info' => ['la-comment-dots', 'Ask the passenger to update their profile.'],
        'visit_office' => ['la-building', 'Ask the passenger to visit the office.'],
        'rejected' => ['la-times-circle', 'Decline this application.'],
    ];
@endphp

@section('header')
    <section class="container-fluid mb-4" bp-section="page-header">
        <a class="review-back" href="{{ backpack_url('person') }}"><i class="la la-arrow-left" aria-hidden="true"></i> Back to people</a>
        <h1 class="review-page-title" bp-section="page-heading">Review account</h1>
        <p class="review-page-subtitle">Check the passenger's identity and choose an account decision.</p>
    </section>
@endsection

@push('after_styles')
    <style>
        .review-back { color: #53647b; font-size: .875rem; font-weight: 600; text-decoration: none; }
        .review-back:hover { color: #185eac; }
        .review-page-title { margin: .7rem 0 .25rem; color: #172b49; font-weight: 750; }
        .review-page-subtitle { margin: 0; color: #5f7086; }
        .review-layout { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 1.25rem; align-items: start; max-width: 1320px; }
        .review-panel { background: #fff; border: 1px solid #e4ebf3; border-radius: 1rem; box-shadow: 0 12px 30px rgba(24, 43, 73, .08); overflow: hidden; }
        .review-panel-header { padding: 1.5rem 1.6rem; border-bottom: 1px solid #edf1f6; }
        .review-panel-body { padding: 1.5rem 1.6rem; }
        .review-heading { margin: 0; color: #172b49; font-size: 1.1rem; font-weight: 700; }
        .review-caption { margin: .3rem 0 0; color: #718096; font-size: .875rem; }
        .review-person { display: flex; align-items: center; gap: 1rem; }
        .review-avatar { display: grid; place-items: center; flex: 0 0 3.25rem; width: 3.25rem; height: 3.25rem; border-radius: 1rem; color: #245c9e; background: #e9f2ff; font-size: 1.5rem; }
        .review-status { display: inline-flex; align-items: center; gap: .4rem; margin-top: .5rem; padding: .3rem .65rem; border-radius: 99px; background: #edf4ff; color: #315d92; font-size: .75rem; font-weight: 700; }
        .review-section-title { margin: 0 0 1rem; color: #283d59; font-size: .75rem; font-weight: 750; letter-spacing: .07em; text-transform: uppercase; }
        .review-details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.1rem 1rem; margin: 0; }
        .review-details dt { margin-bottom: .3rem; color: #738198; font-size: .8rem; font-weight: 500; }
        .review-details dd { margin: 0; color: #263a55; font-size: .9rem; font-weight: 650; overflow-wrap: anywhere; }
        .review-divider { height: 1px; margin: 1.5rem 0; background: #edf1f6; }
        .review-document { display: flex; align-items: center; gap: .8rem; margin-top: 1.25rem; padding: 1rem; border: 1px solid #e5edf7; border-radius: .75rem; background: #f7faff; }
        .review-document-icon { display: grid; place-items: center; flex: 0 0 2.4rem; height: 2.4rem; border-radius: .65rem; background: #e5efff; color: #2b67ac; font-size: 1.25rem; }
        .review-document-title { color: #263a55; font-size: .875rem; font-weight: 700; }
        .review-document a { display: inline-block; margin-top: .15rem; color: #1d64ad; font-size: .85rem; font-weight: 600; }
        .review-missing { margin-top: .15rem; color: #7a8798; font-size: .85rem; }
        .review-audit { margin-top: 1rem; color: #78879a; font-size: .8rem; }
        .review-options { display: grid; gap: .65rem; }
        .review-option { display: block; position: relative; margin: 0; cursor: pointer; }
        .review-option input { position: absolute; top: 1.1rem; right: 1rem; width: 1.1rem; height: 1.1rem; accent-color: #2566b2; }
        .review-option-card { display: flex; align-items: center; gap: .85rem; min-height: 4.2rem; padding: .8rem 2.8rem .8rem .85rem; border: 1px solid #e1e8f1; border-radius: .75rem; background: #fff; transition: border-color .15s, background-color .15s, box-shadow .15s; }
        .review-option:hover .review-option-card { border-color: #a9c5e7; background: #f9fbff; }
        .review-option input:checked + .review-option-card { border-color: #3a78c4; background: #f1f7ff; box-shadow: 0 0 0 1px #3a78c4; }
        .review-option input:focus-visible + .review-option-card { outline: 3px solid #8bb9f0; outline-offset: 2px; }
        .review-option-icon { display: grid; place-items: center; flex: 0 0 2.3rem; height: 2.3rem; border-radius: .65rem; background: #f0f4f9; color: #55708f; font-size: 1.2rem; }
        .review-option input:checked + .review-option-card .review-option-icon { background: #deebfd; color: #225fa9; }
        .review-option-name { display: block; color: #263a55; font-size: .9rem; font-weight: 700; }
        .review-option-description { display: block; margin-top: .15rem; color: #738198; font-size: .8rem; }
        .review-note-label { color: #283d59; font-weight: 700; }
        .review-note { border-color: #dce5ef; border-radius: .7rem; }
        .review-actions { display: flex; flex-wrap: wrap; gap: .65rem; padding-top: .5rem; }
        .review-actions .btn { padding: .65rem 1.1rem; border-radius: .65rem; font-weight: 600; }
        @media (max-width: 991px) { .review-layout { grid-template-columns: 1fr; } }
        @media (max-width: 480px) { .review-panel-header, .review-panel-body { padding: 1.15rem; } .review-details { grid-template-columns: 1fr; } }
    </style>
@endpush

@section('content')
    <div class="review-layout">
        <section class="review-panel" aria-labelledby="passenger-heading">
            <div class="review-panel-header">
                <div class="review-person">
                    <span class="review-avatar"><i class="la la-user" aria-hidden="true"></i></span>
                    <div>
                        <h2 class="review-heading" id="passenger-heading">{{ $person->full_name }}</h2>
                        <span class="review-status"><i class="la la-circle" aria-hidden="true"></i> {{ $person->account_status_label }}</span>
                    </div>
                </div>
            </div>
            <div class="review-panel-body">
                <h3 class="review-section-title">Contact details</h3>
                <dl class="review-details">
                    <div><dt>Email address</dt><dd>{{ $person->user?->email ?: 'Not provided' }}</dd></div>
                    <div><dt>Phone number</dt><dd>{{ $person->phone ?: 'Not provided' }}</dd></div>
                </dl>
                <div class="review-divider"></div>
                <h3 class="review-section-title">Identity verification</h3>
                <dl class="review-details">
                    <div><dt>National ID number</dt><dd>{{ $person->national_id ?: 'Not provided' }}</dd></div>
                    <div><dt>Passport number</dt><dd>{{ $person->passport_number ?: 'Not provided' }}</dd></div>
                </dl>
                <div class="review-document">
                    <span class="review-document-icon"><i class="la la-file-alt" aria-hidden="true"></i></span>
                    <div>
                        <div class="review-document-title">Identification document</div>
                        @if ($person->id_document)
                            <a href="{{ route('person.identification-document', $person->getKey()) }}" target="_blank" rel="noopener noreferrer">View uploaded document <i class="la la-external-link-alt" aria-hidden="true"></i></a>
                        @else
                            <div class="review-missing">No document uploaded</div>
                        @endif
                    </div>
                </div>
                @if ($person->status_reviewed_at)
                    <p class="review-audit mb-0">Last reviewed {{ $person->status_reviewed_at->format('M j, Y H:i') }}{{ $person->statusReviewedBy ? ' by ' . $person->statusReviewedBy->name : '' }}</p>
                @endif
            </div>
        </section>

        <section class="review-panel" aria-labelledby="decision-heading">
            <div class="review-panel-header">
                <h2 class="review-heading" id="decision-heading">Account decision</h2>
                <p class="review-caption">Choose an outcome and add a message if needed.</p>
            </div>
            <div class="review-panel-body">
                <form method="post" action="{{ route('person.account-status', $person->getKey()) }}">
                    @csrf
                    <fieldset class="mb-4">
                        <legend class="review-section-title">Select a decision</legend>
                        <div class="review-options">
                            @foreach ($statuses as $value => $label)
                                <label class="review-option">
                                    <input type="radio" name="account_status" value="{{ $value }}"
                                        @checked(old('account_status', $person->account_status) === $value)
                                        @error('account_status') aria-invalid="true" aria-describedby="decision-error" @enderror>
                                    <span class="review-option-card">
                                        <span class="review-option-icon"><i class="la {{ $decisions[$value][0] }}" aria-hidden="true"></i></span>
                                        <span>
                                            <span class="review-option-name">{{ $label }}</span>
                                            <span class="review-option-description">{{ $decisions[$value][1] }}</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('account_status')
                            <div id="decision-error" class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </fieldset>
                    <div class="mb-4">
                        <label for="status-note" class="form-label review-note-label">Message to the passenger <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea id="status-note" name="status_note" rows="3" maxlength="1000"
                            class="form-control review-note @error('status_note') is-invalid @enderror"
                            aria-describedby="status-note-help"
                            placeholder="For example, please upload a clearer photo of your ID.">{{ old('status_note', $person->status_note) }}</textarea>
                        @error('status_note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small id="status-note-help" class="text-muted">Shown on the passenger's status page and included in the notification email.</small>
                    </div>
                    <div class="review-actions">
                        <button class="btn btn-primary" type="submit"><i class="la la-check me-1" aria-hidden="true"></i> Save decision</button>
                        <a class="btn btn-outline-secondary" href="{{ backpack_url('person') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
