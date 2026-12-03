@if ($entry->status === 'pending' && ! $entry->payment)
    <form method="post" action="{{ route('card-request.reject', $entry->getKey()) }}" class="d-inline"
        onsubmit="return confirm('Reject this bus card request?');">
        @csrf
        <button type="submit" class="btn btn-sm btn-link text-danger"><i class="la la-times" aria-hidden="true"></i> Reject</button>
    </form>
@endif
