@extends('layouts.app')

@section('title', 'Jobs')
@section('meta_description', 'Explore career opportunities at BEM Transport — drivers, mechanics, customer service and office roles.')

@section('content')
    <style>
        .jobs-hero {
            position: relative;
            overflow: hidden;
            padding: 8rem 1rem 4.5rem;
            background: radial-gradient(circle at 85% 20%, #245a90 0, transparent 38%), #0e2c52;
            color: #fff;
        }
        .jobs-hero::after {
            position: absolute;
            right: -5rem;
            bottom: -16rem;
            width: 28rem;
            height: 28rem;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 4rem rgba(255, 255, 255, .025), 0 0 0 8rem rgba(255, 255, 255, .025);
            content: '';
            pointer-events: none;
        }
        .jobs-hero__inner, .jobs-list__container { position: relative; width: 100%; max-width: 70rem; margin: 0 auto; }
        .jobs-hero__inner { z-index: 1; }
        .jobs-hero__eyebrow { color: #fbbf24; font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .jobs-hero__title { margin-top: 1rem; max-width: 44rem; font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; letter-spacing: -.04em; line-height: 1.08; }
        .jobs-hero__intro { max-width: 39rem; margin-top: 1.25rem; color: #d9e6f6; font-size: 1.05rem; line-height: 1.75; }
        .jobs-hero__link { display: inline-flex; align-items: center; gap: .6rem; margin-top: 2rem; padding: .8rem 1.2rem; border-radius: .65rem; background: #fbbf24; color: #102b4b; font-size: .875rem; font-weight: 700; text-decoration: none; }
        .jobs-hero__link:hover { background: #fcd34d; }
        .jobs-list { scroll-margin-top: 5rem; background: #f5f8fc; padding: 4rem 1rem 5rem; }
        .jobs-list__header { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; }
        .jobs-list__eyebrow { color: #1f5da8; font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .jobs-list__title { margin-top: .5rem; color: #102b4b; font-size: clamp(1.7rem, 3vw, 2.25rem); font-weight: 700; letter-spacing: -.03em; }
        .jobs-list__intro { margin-top: .4rem; color: #52657b; line-height: 1.6; }
        .jobs-list__count { padding: .4rem .8rem; border: 1px solid #d8e4f0; border-radius: 9999px; background: #fff; color: #365a7d; font-size: .8rem; font-weight: 600; }
        .jobs-list__results { border: 1px solid #e0e9f2; border-radius: 1rem; background: #fff; box-shadow: 0 8px 28px rgba(15, 42, 75, .045); }
        .jobs-list__item { min-width: 0; padding: 1.5rem; scroll-margin-top: 6rem; }
        .jobs-list__item + .jobs-list__item { border-top: 1px solid #e0e9f2; }
        .jobs-list__summary { display: flex; flex-direction: column; align-items: flex-start; gap: 1rem; cursor: pointer; list-style: none; }
        .jobs-list__summary::-webkit-details-marker { display: none; }
        .jobs-list__summary:focus-visible { outline: 3px solid #f59e0b; outline-offset: 6px; border-radius: .25rem; }
        .jobs-list__summary-content { display: block; min-width: 0; overflow-wrap: anywhere; }
        .jobs-list__summary-heading { display: block; }
        .jobs-list__preview { display: block; max-width: 48rem; margin-top: .75rem; color: #52657b; font-size: .925rem; line-height: 1.65; }
        .jobs-list__more { display: inline-flex; align-items: center; flex-shrink: 0; gap: .5rem; padding: .7rem 1rem; border-radius: .6rem; background: #eaf2fb; color: #184b89; font-size: .875rem; font-weight: 700; }
        .jobs-list__summary:hover .jobs-list__more { background: #d9e6f6; }
        .jobs-list__less-label, .jobs-list__expand[open] .jobs-list__more-label { display: none; }
        .jobs-list__expand[open] .jobs-list__less-label { display: inline; }
        .jobs-list__expand[open] .jobs-list__preview { display: none; }
        .jobs-list__meta svg { width: 1.1rem; height: 1.1rem; flex-shrink: 0; }
        .jobs-list__details { min-width: 0; overflow-wrap: anywhere; }
        .jobs-list__name { display: block; color: #102b4b; font-size: 1.3rem; font-weight: 700; letter-spacing: -.02em; }
        .jobs-list__meta { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem 1rem; margin-top: .65rem; color: #52657b; font-size: .875rem; }
        .jobs-list__meta-item { display: inline-flex; align-items: center; gap: .35rem; min-width: 0; }
        .jobs-list__meta svg { color: #6684a2; }
        .jobs-list__badge { padding: .3rem .7rem; border-radius: 9999px; background: #eaf2fb; color: #184b89; font-size: .75rem; font-weight: 700; }
        .jobs-list__salary { color: #193958; font-weight: 700; }
        .jobs-list__description, .jobs-list__requirements { color: #42566e; line-height: 1.8; white-space: pre-line; }
        .jobs-list__description { margin-top: 1.5rem; }
        .jobs-list__requirements-box { margin-top: 1.25rem; padding: 1.15rem 1.25rem; border-left: 3px solid #f1b431; border-radius: 0 .65rem .65rem 0; background: #f7f9fc; }
        .jobs-list__requirements-title { color: #193958; font-size: .875rem; font-weight: 700; }
        .jobs-list__requirements { margin-top: .45rem; font-size: .925rem; }
        .jobs-list__deadline { color: #915009; font-weight: 600; }
        .jobs-apply { margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid #eaf0f6; }
        .jobs-list__apply-toggle, .jobs-form__submit { display: inline-flex; align-items: center; gap: .65rem; padding: .8rem 1.2rem; border: 0; border-radius: .65rem; background: #184b89; color: #fff; font-size: .875rem; font-weight: 700; cursor: pointer; list-style: none; transition: background .15s ease; }
        .jobs-list__apply-toggle::-webkit-details-marker { display: none; }
        .jobs-list__apply-toggle:hover, .jobs-form__submit:hover { background: #123a6b; }
        .jobs-hero__link:focus-visible, .jobs-list__apply-toggle:focus-visible, .jobs-form__submit:focus-visible { outline: 3px solid #f59e0b; outline-offset: 3px; }
        .jobs-form { max-width: 46rem; margin-top: 1.25rem; padding: 1.25rem; border: 1px solid #dce7f1; border-radius: .85rem; background: #f8fafc; }
        .jobs-form__heading { color: #102b4b; font-size: 1.1rem; font-weight: 700; }
        .jobs-form__intro { margin: .35rem 0 1.25rem; color: #52657b; font-size: .875rem; line-height: 1.6; }
        .jobs-form__grid { display: grid; gap: 1rem; }
        .jobs-form__field label { display: block; margin-bottom: .375rem; color: #193958; font-size: .875rem; font-weight: 600; }
        .jobs-form__field input, .jobs-form__field textarea { width: 100%; padding: .7rem .875rem; border: 1px solid #cbd5e1; border-radius: .5rem; background: #fff; color: #0f172a; font-size: .875rem; }
        .jobs-form__field input:focus, .jobs-form__field textarea:focus { outline: 2px solid #184b89; outline-offset: 1px; }
        .jobs-form__hint { margin-top: .375rem; color: #64748b; font-size: .75rem; }
        .jobs-form__error { margin-top: .375rem; color: #b91c1c; font-size: .8125rem; }
        .jobs-form__honeypot { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
        .jobs-list__success { margin-top: 1.5rem; padding: .875rem 1.25rem; border: 1px solid #bbf7d0; border-radius: .75rem; background: #f0fdf4; color: #15803d; font-size: .875rem; font-weight: 500; }
        .jobs-list__empty { padding: 2.5rem; color: #52657b; line-height: 1.7; text-align: center; }
        @media (min-width: 640px) {
            .jobs-hero { padding: 9rem 1.5rem 5rem; }
            .jobs-list { padding: 5rem 1.5rem 6rem; }
            .jobs-list__item { padding: 1.75rem 2rem; }
            .jobs-list__summary { flex-direction: row; align-items: center; justify-content: space-between; gap: 2rem; }
            .jobs-form { padding: 1.75rem; }
        }
    </style>

    <section class="jobs-hero">
        <div class="jobs-hero__inner">
            <p class="jobs-hero__eyebrow">Careers at BEM Transport</p>
            <h1 class="jobs-hero__title">Work that moves people forward.</h1>
            <p class="jobs-hero__intro">Join the team that keeps our communities moving — from drivers and mechanics to customer service and office staff.</p>
            <a class="jobs-hero__link" href="#open-positions">Explore opportunities <span aria-hidden="true">&darr;</span></a>
        </div>
    </section>

    <section class="jobs-list" id="open-positions" aria-labelledby="jobs-heading">
        <div class="jobs-list__container">
            <div class="jobs-list__header">
                <div>
                    <p class="jobs-list__eyebrow">Find your place</p>
                    <h2 class="jobs-list__title" id="jobs-heading">Current openings</h2>
                    <p class="jobs-list__intro">Explore our open roles and find the right opportunity for you.</p>
                </div>
                <p class="jobs-list__count">{{ $jobPostings->count() }} {{ \Illuminate\Support\Str::plural('open position', $jobPostings->count()) }}</p>
            </div>

            <div class="jobs-list__results">
            @forelse ($jobPostings as $jobPosting)
                @php
                    $formHasErrors = $errors->any() && (string) old('job_posting_id') === (string) $jobPosting->id;
                    $wasSubmitted = (string) session('jobs_application_success') === (string) $jobPosting->id;
                @endphp
                <article class="jobs-list__item" id="job-{{ $jobPosting->id }}">
                    <details class="jobs-list__expand" @if ($formHasErrors || $wasSubmitted) open @endif>
                        <summary class="jobs-list__summary">
                            <span class="jobs-list__summary-content">
                                <span class="jobs-list__name" role="heading" aria-level="3">{{ $jobPosting->title }}</span>
                                <span class="jobs-list__meta">
                                    @if ($jobPosting->department)
                                        <span class="jobs-list__meta-item">{{ $jobPosting->department }}</span>
                                    @endif
                                    <span class="jobs-list__meta-item">
                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg>
                                        {{ $jobPosting->location }}
                                    </span>
                                    <span class="jobs-list__badge">{{ $jobPosting->employment_type_label }}</span>
                                    @if ($jobPosting->salary_range)
                                        <span class="jobs-list__salary">{{ $jobPosting->salary_range }}</span>
                                    @endif
                                    @if ($jobPosting->closes_at)
                                        <span class="jobs-list__deadline">Apply by {{ $jobPosting->closes_at->format('j F Y') }}</span>
                                    @endif
                                </span>
                                <span class="jobs-list__preview">{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($jobPosting->description), 180) }}</span>
                            </span>
                            <span class="jobs-list__more">
                                <span class="jobs-list__more-label">Read more</span>
                                <span class="jobs-list__less-label">Show less</span>
                                <span aria-hidden="true">&rarr;</span>
                            </span>
                        </summary>
                        <div class="jobs-list__details">
                        <p class="jobs-list__description">{{ $jobPosting->description }}</p>
                        @if ($jobPosting->requirements)
                            <div class="jobs-list__requirements-box">
                                <h4 class="jobs-list__requirements-title">What we're looking for</h4>
                                <p class="jobs-list__requirements">{{ $jobPosting->requirements }}</p>
                            </div>
                        @endif
                        @if ($wasSubmitted)
                            <p class="jobs-list__success" data-jobs-scroll>
                                Thank you — your application for {{ $jobPosting->title }} has been received. We will be in touch.
                            </p>
                        @else
                            <details class="jobs-apply" @if ($formHasErrors) open data-jobs-scroll @endif>
                                <summary class="jobs-list__apply-toggle">Apply for this role <span aria-hidden="true">&rarr;</span></summary>
                                <form class="jobs-form" action="{{ route('jobs.apply', $jobPosting) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="job_posting_id" value="{{ $jobPosting->id }}">
                                    <div class="jobs-form__honeypot" aria-hidden="true">
                                        <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                                    </div>
                                    <h4 class="jobs-form__heading">Apply for {{ $jobPosting->title }}</h4>
                                    <p class="jobs-form__intro">Share your details and attach your CV to submit your application.</p>
                                    <div class="jobs-form__grid">
                                        <div class="jobs-form__field">
                                            <label for="name-{{ $jobPosting->id }}">Full name *</label>
                                            <input id="name-{{ $jobPosting->id }}" type="text" name="name" value="{{ $formHasErrors ? old('name') : '' }}" required maxlength="150">
                                            @if ($formHasErrors && $errors->has('name'))
                                                <p class="jobs-form__error">{{ $errors->first('name') }}</p>
                                            @endif
                                        </div>
                                        <div class="jobs-form__field">
                                            <label for="email-{{ $jobPosting->id }}">Email address *</label>
                                            <input id="email-{{ $jobPosting->id }}" type="email" name="email" value="{{ $formHasErrors ? old('email') : '' }}" required maxlength="255">
                                            @if ($formHasErrors && $errors->has('email'))
                                                <p class="jobs-form__error">{{ $errors->first('email') }}</p>
                                            @endif
                                        </div>
                                        <div class="jobs-form__field">
                                            <label for="phone-{{ $jobPosting->id }}">Phone number</label>
                                            <input id="phone-{{ $jobPosting->id }}" type="tel" name="phone" value="{{ $formHasErrors ? old('phone') : '' }}" maxlength="50">
                                            @if ($formHasErrors && $errors->has('phone'))
                                                <p class="jobs-form__error">{{ $errors->first('phone') }}</p>
                                            @endif
                                        </div>
                                        <div class="jobs-form__field">
                                            <label for="cover-letter-{{ $jobPosting->id }}">Cover letter</label>
                                            <textarea id="cover-letter-{{ $jobPosting->id }}" name="cover_letter" rows="5" maxlength="5000" placeholder="Tell us why you're a good fit for this role.">{{ $formHasErrors ? old('cover_letter') : '' }}</textarea>
                                            @if ($formHasErrors && $errors->has('cover_letter'))
                                                <p class="jobs-form__error">{{ $errors->first('cover_letter') }}</p>
                                            @endif
                                        </div>
                                        <div class="jobs-form__field">
                                            <label for="cv-{{ $jobPosting->id }}">CV / Resume *</label>
                                            <input id="cv-{{ $jobPosting->id }}" type="file" name="cv" accept=".pdf,.doc,.docx" required>
                                            <p class="jobs-form__hint">PDF or Word document, max 5&nbsp;MB.</p>
                                            @if ($formHasErrors && $errors->has('cv'))
                                                <p class="jobs-form__error">{{ $errors->first('cv') }}</p>
                                            @endif
                                        </div>
                                        <div>
                                            <button type="submit" class="jobs-form__submit">Submit application</button>
                                        </div>
                                    </div>
                                </form>
                            </details>
                        @endif
                        </div>
                    </details>
                </article>
            @empty
                <p class="jobs-list__empty">There are no open positions at the moment. Please check back soon.</p>
            @endforelse
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var target = document.querySelector('[data-jobs-scroll]');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
@endsection
