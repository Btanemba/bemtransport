@if ($entry->status === 'pending' && $entry->isPaymentSatisfied())
    <a href="{{ route('card-request.allocate', $entry->getKey()) }}"
        class="btn btn-sm btn-primary rounded-pill shadow-sm px-3 fw-semibold me-1">
        <i class="la la-id-card me-1" aria-hidden="true"></i> Allocate card
    </a>
@endif
