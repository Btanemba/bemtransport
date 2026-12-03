@if($auth ?? true)
    @if (backpack_auth()->guest())
        <li class="nav-item">
            <a class="nav-link" href="{{ route('backpack.auth.login') }}">
                <i class="nav-icon la la-sign-in-alt d-block d-lg-none d-xl-block"></i> <span>{{ trans('backpack::base.login') }}</span>
            </a>
        </li>
    @else
        @php
            $sidebarDisplayName = backpack_user()->person?->last_name ?: backpack_user()->name;
        @endphp
        <li class="nav-item d-none d-lg-block">
            <span class="nav-link">
                <span class="avatar avatar-sm rounded-circle me-2">
                    <img class="avatar avatar-sm rounded-circle bg-transparent" src="{{ backpack_avatar_url(backpack_auth()->user()) }}"
                        alt="{{ $sidebarDisplayName }}" onerror="this.style.display='none'"
                        style="margin: 0;position: absolute;left: 0;z-index: 1;">
                    <span class="avatar avatar-sm rounded-circle backpack-avatar-menu-container text-center">
                        {{ $sidebarDisplayName ? mb_substr($sidebarDisplayName, 0, 1, 'UTF-8') : 'A' }}
                    </span>
                </span>
                {{ $sidebarDisplayName }}
            </span>
        </li>
    @endif
    <li class="nav-separator"></li>
@endif
