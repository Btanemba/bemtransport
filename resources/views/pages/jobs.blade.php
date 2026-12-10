@extends('layouts.app')

@section('title', 'Jobs')
@section('meta_description', 'Explore career opportunities at BEM Transport — drivers, mechanics, customer service and office roles.')

@section('content')
    <style>
        .jobs-list {
            background: #fff;
            padding: 4rem 1rem;
        }

        .jobs-list__container {
            width: 100%;
            max-width: 64rem;
            margin: 0 auto;
        }

        .jobs-list__header {
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .jobs-list__eyebrow {
            color: #184b89;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .jobs-list__title {
            margin-top: 0.5rem;
            color: #0f172a;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .jobs-list__item {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.75rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .jobs-list__details {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .jobs-list__name {
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .jobs-list__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1rem;
            margin-top: 0.5rem;
            color: #184b89;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .jobs-list__badge {
            display: inline-block;
            padding: 0.125rem 0.625rem;
            border-radius: 9999px;
            background: #eff6ff;
            color: #184b89;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .jobs-list__description,
        .jobs-list__requirements {
            max-width: 42rem;
            margin-top: 0.75rem;
            color: #475569;
            line-height: 1.75;
            white-space: pre-line;
        }

        .jobs-list__requirements-title {
            margin-top: 1rem;
            color: #0f172a;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .jobs-list__deadline {
            margin-top: 0.75rem;
            color: #b45309;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .jobs-list__aside {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            align-items: flex-start;
        }

        .jobs-list__salary {
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
        }

        .jobs-list__apply-toggle {
            display: inline-block;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            background: #184b89;
            color: #fff;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            list-style: none;
            transition: background 0.15s ease;
        }

        .jobs-list__apply-toggle::-webkit-details-marker {
            display: none;
        }

        .jobs-list__apply-toggle:hover {
            background: #123a6b;
        }

        .jobs-form {
            max-width: 42rem;
            margin-top: 1.25rem;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            background: #f8fafc;
        }

        .jobs-form__grid {
            display: grid;
            gap: 1rem;
        }

        .jobs-form__field label {
            display: block;
            margin-bottom: 0.375rem;
            color: #0f172a;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .jobs-form__field input,
        .jobs-form__field textarea {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            background: #fff;
            color: #0f172a;
            font-size: 0.875rem;
        }

        .jobs-form__field input:focus,
        .jobs-form__field textarea:focus {
            outline: 2px solid #184b89;
            outline-offset: 1px;
        }

        .jobs-form__hint {
            margin-top: 0.375rem;
            color: #64748b;
            font-size: 0.75rem;
        }

        .jobs-form__error {
            margin-top: 0.375rem;
            color: #b91c1c;
            font-size: 0.8125rem;
        }

        .jobs-form__honeypot {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }

        .jobs-form__submit {
            display: inline-block;
            padding: 0.625rem 1.75rem;
            border: 0;
            border-radius: 9999px;
            background: #184b89;
            color: #fff;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .jobs-form__submit:hover {
            background: #123a6b;
        }

        .jobs-list__success {
            max-width: 42rem;
            margin-top: 1rem;
            padding: 0.875rem 1.25rem;
            border: 1px solid #bbf7d0;
            border-radius: 0.75rem;
            background: #f0fdf4;
            color: #15803d;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .jobs-list__empty {
            padding: 2.5rem 0;
            color: #475569;
        }

        @media (min-width: 640px) {
            .jobs-list {
                padding: 5rem 1.5rem;
            }

            .jobs-list__item {
                flex-direction: row;
                align-items: flex-start;
                justify-content: space-between;
                gap: 2rem;
            }

            .jobs-list__aside {
                flex-shrink: 0;
                align-items: flex-end;
                text-align: right;
            }
        }
    </style>

    <section class="bg-brand-900 pt-16">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase text-accent-400">Careers</p>
            <h1 class="mt-3 text-4xl font-bold text-white sm:text-5xl">Work with us</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-brand-100">Join the team that keeps our communities moving — from drivers and mechanics to customer service and office staff.</p>
            <p class="mt-3 max-w-2xl text-lg leading-8 text-brand-100">Browse our current openings below and apply for the role that fits you.</p>
        </div>
    </section>

    <section class="jobs-list">
        <div class="jobs-list__container">
            <div class="jobs-list__header">
                <div>
                    <p class="jobs-list__eyebrow">Careers</p>
                    <h2 class="jobs-list__title">Current openings</h2>
                </div>
            </div>

            @forelse ($jobPostings as $jobPosting)
                @php
                    $formHasErrors = $errors->any() && (string) old('job_posting_id') === (string) $jobPosting->id;
                    $wasSubmitted = (string) session('jobs_application_success') === (string) $jobPosting->id;
                @endphp
                <article class="jobs-list__item" id="job-{{ $jobPosting->id }}">
                    <div class="jobs-list__details">
                        <h3 class="jobs-list__name">{{ $jobPosting->title }}</h3>
                        <div class="jobs-list__meta">
                            @if ($jobPosting->department)
                                <span>{{ $jobPosting->department }}</span>
                            @endif
                            <span>{{ $jobPosting->location }}</span>
                            <span class="jobs-list__badge">{{ $jobPosting->employment_type_label }}</span>
                        </div>
                        <p class="jobs-list__description">{{ $jobPosting->description }}</p>
                        @if ($jobPosting->requirements)
                            <p class="jobs-list__requirements-title">Requirements</p>
                            <p class="jobs-list__requirements">{{ $jobPosting->requirements }}</p>
                        @endif
                        @if ($jobPosting->closes_at)
                            <p class="jobs-list__deadline">Apply by {{ $jobPosting->closes_at->format('j F Y') }}</p>
                        @endif

                        @if ($wasSubmitted)
                            <p class="jobs-list__success" data-jobs-scroll>
                                Thank you — your application for {{ $jobPosting->title }} has been received. We will be in touch.
                            </p>
                        @else
                            <details class="jobs-apply" @if ($formHasErrors) open data-jobs-scroll @endif style="margin-top: 1.25rem;">
                                <summary class="jobs-list__apply-toggle">Apply now</summary>
                                <form class="jobs-form" action="{{ route('jobs.apply', $jobPosting) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="job_posting_id" value="{{ $jobPosting->id }}">
                                    <div class="jobs-form__honeypot" aria-hidden="true">
                                        <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                                    </div>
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
                    @if ($jobPosting->salary_range)
                        <div class="jobs-list__aside">
                            <p class="jobs-list__salary">{{ $jobPosting->salary_range }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <p class="jobs-list__empty">There are no open positions at the moment. Please check back soon.</p>
            @endforelse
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
