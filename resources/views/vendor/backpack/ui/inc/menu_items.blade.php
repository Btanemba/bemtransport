{{-- This file is used for menu items by any Backpack v7 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<x-backpack::menu-item title="My profile" icon="las la-user-circle" :link="route('person.my-profile')" />

@unless (backpack_user()?->hasAdministratorRole())
    <x-backpack::menu-item title="My bus card" icon="las la-id-card" :link="route('bus-card.index')" />
@endunless

@if (backpack_user()?->hasAdministratorRole())
	<x-backpack::menu-item title="Roles" icon="las la-user-tag" :link="backpack_url('bem-role')" />
	<x-backpack::menu-item title="People" icon="las la-user" :link="backpack_url('person')" />
	<x-backpack::menu-item title="Pass types" icon="las la-ticket-alt" :link="backpack_url('pass-type')" />
    <x-backpack::menu-item title="Passenger passes" icon="las la-ticket-alt" :link="backpack_url('passenger-pass')" />
	<x-backpack::menu-item title="Bus cards" icon="las la-id-card" :link="backpack_url('rfid-card')" />
    @php $pendingCardRequests = \App\Models\CardRequest::pending()->count(); @endphp
    <x-backpack::menu-item :title="'Bus Card Requests' . ($pendingCardRequests ? ' (' . $pendingCardRequests . ')' : '')"
        icon="las la-inbox" :link="backpack_url('card-request')" />
    <x-backpack::menu-item title="Vehicles" icon="las la-bus" :link="backpack_url('vehicle')" />
    <x-backpack::menu-item title="Driver Assignments" icon="las la-calendar-check" :link="backpack_url('driver-assignment')" />
    @php $newJobApplications = \App\Models\JobApplication::where('status', \App\Models\JobApplication::STATUS_NEW)->count(); @endphp
    <x-backpack::menu-dropdown title="Jobs" icon="las la-briefcase">
        <x-backpack::menu-dropdown-item title="Job postings" icon="las la-briefcase" :link="backpack_url('job-posting')" />
        <x-backpack::menu-dropdown-item :title="'Job Applications' . ($newJobApplications ? ' (' . $newJobApplications . ')' : '')"
            icon="las la-file-alt" :link="backpack_url('job-application')" />
    </x-backpack::menu-dropdown>
    <x-backpack::menu-dropdown title="Transport Network" icon="las la-project-diagram">
        <x-backpack::menu-dropdown-item title="Stops" icon="las la-map-marker-alt" :link="backpack_url('stop')" />
        <x-backpack::menu-dropdown-item title="Routes" icon="las la-route" :link="backpack_url('transport-route')" />
    </x-backpack::menu-dropdown>
@endif
