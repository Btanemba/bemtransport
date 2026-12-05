@php
    $photos = array_values(array_filter((array) ($entry->photos ?? []), 'is_string'));
    $first = $photos[0] ?? null;
    $photoUrl = $first ? url('storage/'.$first) : null;
    $extra = max(count($photos) - 1, 0);
@endphp

@if ($photoUrl)
    <span style="position: relative; display: inline-block;">
        <img src="{{ $photoUrl }}" width="48" height="48" loading="lazy" decoding="async" alt="" style="width: 48px; height: 48px; border-radius: 6px; object-fit: cover;">
        @if ($extra)
            <span style="position: absolute; right: -6px; bottom: -4px; background: #206bc4; color: #fff; font-size: .7rem; padding: 0 5px; border-radius: 8px;">+{{ $extra }}</span>
        @endif
    </span>
@else
    <span aria-hidden="true" style="display: inline-grid; place-items: center; width: 48px; height: 48px; border-radius: 6px; background: #e8f1ef; color: #4a726a;"><i class="la la-bus"></i></span>
@endif
