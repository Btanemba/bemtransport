@if ($entry->status === 'pending' && ! $entry->payment)
    <form method="post" action="{{ route('card-request.reject', $entry->getKey()) }}" class="d-inline"
        onsubmit="return confirm('Reject this bus card request?');">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill shadow-sm px-3 fw-semibold">
            <i class="la la-times me-1" aria-hidden="true"></i> Reject
        </button>
    </form>
@endif
