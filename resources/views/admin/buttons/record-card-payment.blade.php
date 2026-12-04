@if ($entry->status === 'pending' && ! $entry->payment_exempt && ! $entry->payment)
    <a href="{{ route('card-request.payment', $entry->getKey()) }}"
        class="btn btn-sm btn-success rounded-pill shadow-sm px-3 fw-semibold me-1">
        <i class="la la-money-bill me-1" aria-hidden="true"></i> Record cash payment
    </a>
@endif
