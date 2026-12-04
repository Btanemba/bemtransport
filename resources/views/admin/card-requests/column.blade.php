@if ($column['name'] === 'photo')
    @if ($entry->person?->profile_photo)
        <img class="request-avatar" src="{{ \App\Support\ProfilePhoto::temporaryUrl($entry->person->profile_photo) }}" width="44" height="44" loading="lazy" decoding="async" alt="">
    @else
        <span class="request-avatar request-avatar--initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($entry->person?->first_name ?: '?', 0, 1)) }}</span>
    @endif
@elseif ($column['name'] === 'status')
    <span class="request-badge request-badge--{{ $entry->status }}">{{ \App\Models\CardRequest::STATUSES[$entry->status] ?? $entry->status }}</span>
@elseif ($column['name'] === 'payment_status')
    @if ($entry->payment_exempt)
        <span class="request-badge request-badge--exempt">Exempt</span>
    @elseif ($entry->isPaymentSatisfied())
        <span class="request-badge request-badge--paid">Paid</span>
    @else
        <span class="request-badge request-badge--unpaid">Unpaid</span>
    @endif
@endif
