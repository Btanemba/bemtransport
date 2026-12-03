@if ($entry->status === 'pending' && ! $entry->payment_exempt && ! $entry->payment)
    <a href="{{ route('card-request.payment', $entry->getKey()) }}" class="btn btn-sm btn-link">
        <i class="la la-money-bill" aria-hidden="true"></i> Record cash payment
    </a>
@endif
