@if ($entry->bemRoles->contains('code', 'PSG'))
    <a href="{{ route('person.account-status.review', $entry->getKey()) }}"
        class="btn btn-sm btn-outline-primary rounded-pill shadow-sm px-3 fw-semibold">
        <i class="la la-user-check me-1" aria-hidden="true"></i> Review account
    </a>
@endif
