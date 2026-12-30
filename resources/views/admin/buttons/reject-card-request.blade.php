@if ($entry->status === 'pending' && ! $entry->payment)
    <form method="post" action="{{ route('card-request.reject', $entry->getKey()) }}" class="d-inline js-reject-card-request-form">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill shadow-sm px-3 fw-semibold">
            <i class="la la-times me-1" aria-hidden="true"></i> Reject
        </button>
        <small class="text-danger reject-card-request-error" role="alert" hidden>
            The confirmation dialog could not be loaded. Please reload the page and try again.
        </small>
    </form>
@endif
