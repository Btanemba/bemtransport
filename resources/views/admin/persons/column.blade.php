@if ($column['name'] === 'person')
    @php
        $fullName = trim(($entry->first_name ?? '') . ' ' . ($entry->last_name ?? '')) ?: '—';
        $initials = mb_strtoupper(mb_substr($entry->first_name ?: '', 0, 1) . mb_substr($entry->last_name ?: '', 0, 1)) ?: '?';
    @endphp
    <span class="person-cell">
        @if ($entry->profile_photo)
            <img class="person-avatar" src="{{ \App\Support\ProfilePhoto::temporaryUrl($entry->profile_photo) }}" width="44" height="44" loading="lazy" decoding="async" alt="">
        @else
            <span class="person-avatar person-avatar--initials" aria-hidden="true">{{ $initials }}</span>
        @endif
        <span class="person-cell-meta">
            <span class="person-cell-name">{{ $fullName }}</span>
            @if ($entry->phone)
                <span class="person-cell-sub">{{ $entry->phone }}</span>
            @endif
        </span>
    </span>
@elseif ($column['name'] === 'bemRoles')
    @forelse ($entry->bemRoles as $role)
        <span class="person-badge person-badge--role">{{ $role->name }}</span>
    @empty
        <span class="text-muted">—</span>
    @endforelse
@elseif ($column['name'] === 'account_status')
    <span class="person-badge person-badge--{{ $entry->account_status ?: 'none' }}">
        {{ \App\Models\Person::STATUSES[$entry->account_status] ?? ($entry->account_status ?: '—') }}
    </span>
@endif
