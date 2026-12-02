{{-- This file is used for menu items by any Backpack v7 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<x-backpack::menu-item title="Roles" icon="las la-user-tag" :link="backpack_url('bem-role')" />
<x-backpack::menu-item title="People" icon="las la-user" :link="backpack_url('person')" />


<x-backpack::menu-item title="Pass types" icon="las la-ticket-alt" :link="backpack_url('pass-type')" />
@if (backpack_user()?->hasAdministratorRole())
	<x-backpack::menu-item title="Bus cards" icon="las la-id-card" :link="backpack_url('rfid-card')" />
@endif
