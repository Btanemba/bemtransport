@if ($entry->status === 'pending' && $entry->isPaymentSatisfied())
    <a href="{{ route('card-request.allocate', $entry->getKey()) }}" class="btn btn-sm btn-link">
        <i class="la la-id-card" aria-hidden="true"></i> Allocate card
    </a>
@endif
