@php
    $status = $entry->status;
    $labels = [
        'pending_payment' => 'Pending payment',
        'payment_failed' => 'Payment failed',
        'paid' => 'Paid',
        'cancelled' => 'Cancelled',
        'suspended' => 'Suspended',
        'refunded' => 'Refunded',
    ];
    $classes = [
        'pending_payment' => 'pending',
        'payment_failed' => 'failed',
        'paid' => 'paid',
        'cancelled' => 'cancelled',
        'suspended' => 'suspended',
        'refunded' => 'refunded',
    ];
@endphp

<span class="passenger-pass-badge passenger-pass-badge--{{ $classes[$status] ?? 'cancelled' }}">
    {{ $labels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
</span>
