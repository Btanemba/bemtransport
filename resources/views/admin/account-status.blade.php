@extends(backpack_view('blank'))

@php
    use App\Models\Person;

    $statusConfig = [
        Person::STATUS_PENDING => [
            'icon' => 'la-hourglass-half',
            'color' => 'warning',
            'title' => 'Your account is under review',
            'message' => 'Thank you for completing your profile. An Administrator is reviewing your account. You will receive an email as soon as it has been approved.',
        ],
        Person::STATUS_MORE_INFO => [
            'icon' => 'la-info-circle',
            'color' => 'info',
            'title' => 'More information needed',
            'message' => 'We need a few more details before we can approve your account. Please review the message below, update your profile and we will take another look.',
        ],
        Person::STATUS_VISIT_OFFICE => [
            'icon' => 'la-building',
            'color' => 'primary',
            'title' => 'Please visit our office',
            'message' => 'To complete your registration we need to see you in person. Please visit a BEM Transport office with your identification document.',
        ],
        Person::STATUS_REJECTED => [
            'icon' => 'la-times-circle',
            'color' => 'danger',
            'title' => 'Your account was not approved',
            'message' => 'Unfortunately your account application has been rejected. If you believe this is a mistake, please contact a BEM Transport office.',
        ],
    ];

    $config = $statusConfig[$person->account_status] ?? $statusConfig[Person::STATUS_PENDING];
@endphp

@section('header')
    <section class="container-fluid mb-3" bp-section="page-header">
        <h1 bp-section="page-heading">Account Status</h1>
    </section>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5 text-center">
                    <span class="avatar avatar-xl rounded-circle bg-{{ $config['color'] }}-lt mb-3">
                        <i class="la {{ $config['icon'] }} la-2x text-{{ $config['color'] }}" aria-hidden="true"></i>
                    </span>
                    <div class="mb-2">
                        <span class="badge bg-{{ $config['color'] }}-lt text-{{ $config['color'] }} text-uppercase fw-semibold">
                            {{ $person->account_status_label }}
                        </span>
                    </div>
                    <h2 class="mb-3">{{ $config['title'] }}</h2>
                    <p class="text-muted mb-0">{{ $config['message'] }}</p>

                    @if (filled($person->status_note))
                        <div class="alert alert-{{ $config['color'] }} text-start mt-4 mb-0" role="alert">
                            <h4 class="alert-title">Message from our team</h4>
                            <div>{{ $person->status_note }}</div>
                        </div>
                    @endif

                    <div class="mt-4 d-flex flex-wrap gap-2 justify-content-center">
                        @if ($person->account_status === Person::STATUS_MORE_INFO)
                            <a href="{{ route('person.my-profile') }}" class="btn btn-primary">
                                <i class="la la-user-edit me-1" aria-hidden="true"></i> Update my profile
                            </a>
                        @endif
                        <a href="{{ route('backpack.auth.logout') }}" class="btn btn-outline-secondary">
                            <i class="la la-sign-out-alt me-1" aria-hidden="true"></i> Log out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
