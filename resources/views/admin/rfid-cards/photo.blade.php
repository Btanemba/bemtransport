@php
    $photoPath = $entry->person?->profile_photo;
    $photoUrl = \App\Support\ProfilePhoto::temporaryUrl($photoPath);
@endphp

@if ($photoUrl)
    <img src="{{ $photoUrl }}" width="48" height="48" loading="lazy" decoding="async" alt="" style="width: 48px; height: 48px; border-radius: 6px; object-fit: cover;">
@else
    <span aria-hidden="true" style="display: inline-grid; place-items: center; width: 48px; height: 48px; border-radius: 6px; background: #e8f1ef; color: #4a726a;"><i class="la la-user"></i></span>
@endif
