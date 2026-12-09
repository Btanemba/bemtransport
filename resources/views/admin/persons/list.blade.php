@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .people-workspace { max-width: 1600px; margin: 0 auto; color: #1b2c47; }
    .people-hero { position: relative; overflow: hidden; display: flex; justify-content: space-between; align-items: end; gap: 1.5rem; padding: clamp(1.5rem, 3vw, 2.4rem); border-radius: 1.3rem; background: linear-gradient(120deg, #102746, #1d4872 65%, #186b71); box-shadow: 0 16px 40px rgba(17, 44, 75, .2); color: #fff; }
    .people-hero::after { position: absolute; right: 4%; top: -8rem; width: 23rem; height: 23rem; border: 3rem solid rgba(255,255,255,.04); border-radius: 50%; content: ''; pointer-events: none; }
    .people-hero > * { position: relative; z-index: 1; }
    .people-eyebrow { color: #a7dce0; font-size: .73rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
    .people-hero h1 { margin: .55rem 0 .45rem; color: #fff; font-size: clamp(1.65rem, 3vw, 2.3rem); font-weight: 750; letter-spacing: -.03em; }
    .people-hero p { margin: 0; color: #c9dbe8; font-size: .92rem; }
    .people-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .people-stat { display: flex; gap: 1rem; align-items: start; min-width: 0; padding: 1.3rem; border: 1px solid #e6edf4; border-radius: 1rem; background: #fff; box-shadow: 0 8px 26px rgba(20, 42, 68, .06); }
    .people-stat-icon { display: grid; place-items: center; flex: 0 0 2.8rem; height: 2.8rem; border-radius: .85rem; font-size: 1.35rem; background: #eaf2ff; color: #3468ad; }
    .people-stat-icon--pending { background: #fff5df; color: #a96d0b; }
    .people-stat-icon--approved { background: #e3f8f2; color: #16846d; }
    .people-stat-label { margin: .05rem 0 .35rem; color: #6b7b90; font-size: .8rem; font-weight: 600; }
    .people-stat-value { color: #172d4a; font-size: 1.55rem; font-weight: 750; line-height: 1.2; overflow-wrap: anywhere; }
    .people-stat-note { margin-top: .35rem; color: #7c8b9b; font-size: .75rem; }
    .people-table-panel { padding: clamp(1rem, 2vw, 1.6rem); border: 1px solid #e6edf4; border-radius: 1rem; background: #fff; box-shadow: 0 10px 30px rgba(20, 42, 68, .07); }
    .people-table-title { margin: 0; font-size: 1.1rem; font-weight: 750; color: #1b304d; }
    .people-table-subtitle { margin: .3rem 0 1rem; color: #728198; font-size: .85rem; }
    .people-filters { display: flex; flex-wrap: wrap; align-items: end; gap: .75rem; margin-bottom: 1rem; }
    .people-filters label { display: block; margin-bottom: .25rem; color: #53647b; font-size: .8rem; font-weight: 600; }
    .people-filters select { min-width: 10rem; }
    .people-workspace .datatable-header h1 { display: none; }
    .people-workspace .datatable-header { min-height: 1.5rem; color: #718198; font-size: .8rem; }
    .people-workspace .datatable-header p { margin-left: 0 !important; }
    .people-workspace .datatable-search-input { border: 1px solid #dde7f1; border-radius: .7rem; background-color: #f8fafc; }
    .people-workspace .crud-table { border: 1px solid #edf1f6 !important; border-radius: .8rem !important; box-shadow: none !important; overflow: hidden; }
    .people-workspace .crud-table thead th { padding: 1rem .85rem; border-bottom: 1px solid #e8eef5; background: #f6f9fc; color: #718198; font-size: .7rem; font-weight: 700; letter-spacing: .045em; text-transform: uppercase; }
    .people-workspace .crud-table tbody td { padding: 1rem .85rem; border-color: #edf1f6; background: #fff; color: #34445c; font-size: .86rem; vertical-align: middle; }
    .people-workspace .crud-table tbody tr:hover td { background: #f8fbff; }
    .people-workspace .crud-table tfoot { display: none; }
    .people-workspace .crud-table .btn { margin: .15rem; }
    .person-cell { display: inline-flex; align-items: center; gap: .7rem; }
    .person-avatar { display: inline-grid; place-items: center; flex: 0 0 2.7rem; width: 2.7rem; height: 2.7rem; border-radius: 50%; object-fit: cover; box-shadow: 0 0 0 2px #fff, 0 2px 6px rgba(20, 42, 68, .18); }
    .person-avatar--initials { background: linear-gradient(135deg, #1d4872, #186b71); color: #fff; font-size: .85rem; font-weight: 700; letter-spacing: .04em; }
    .person-cell-name { display: block; color: #1b304d; font-weight: 650; line-height: 1.25; }
    .person-cell-sub { display: block; margin-top: .1rem; color: #7c8b9b; font-size: .78rem; }
    .person-badge { display: inline-flex; align-items: center; gap: .35rem; margin: .1rem .15rem .1rem 0; padding: .35rem .65rem; border-radius: 999px; font-size: .72rem; font-weight: 700; white-space: nowrap; background: #eef2f6; color: #53647b; }
    .person-badge::before { width: .4rem; height: .4rem; border-radius: 50%; background: currentColor; content: ''; }
    .person-badge--pending { background: #fff4dc; color: #9a6207; }
    .person-badge--approved { background: #e3f7ed; color: #18764d; }
    .person-badge--more_info { background: #eaf2ff; color: #3668a6; }
    .person-badge--visit_office { background: #f1ecff; color: #6744b8; }
    .person-badge--rejected { background: #feebeb; color: #b13636; }
    .person-badge--role { background: #eaf2ff; color: #3668a6; }
    @media (max-width: 900px) { .people-hero { align-items: start; flex-direction: column; } .people-stats { grid-template-columns: 1fr; } }
    @media (max-width: 480px) { .people-hero { border-radius: 1rem; } }
</style>
@endpush

@section('content')
@php
    $statusCounts = $statusCounts ?? collect();
@endphp
<div class="people-workspace" bp-section="crud-operation-list">
    <div class="people-hero">
        <div>
            <div class="people-eyebrow"><i class="la la-users" aria-hidden="true"></i> User management</div>
            <h1>People</h1>
            <p>Manage passenger and staff profiles, roles and account approvals.</p>
        </div>
    </div>

    <div class="people-stats">
        <div class="people-stat">
            <span class="people-stat-icon"><i class="la la-users" aria-hidden="true"></i></span>
            <div><div class="people-stat-label">Total people</div><div class="people-stat-value">{{ $statusCounts->sum() }}</div><div class="people-stat-note">Everyone registered in the system</div></div>
        </div>
        <div class="people-stat">
            <span class="people-stat-icon people-stat-icon--pending"><i class="la la-hourglass-half" aria-hidden="true"></i></span>
            <div><div class="people-stat-label">Pending approval</div><div class="people-stat-value">{{ $statusCounts->get(\App\Models\Person::STATUS_PENDING, 0) }}</div><div class="people-stat-note">Accounts waiting for review</div></div>
        </div>
        <div class="people-stat">
            <span class="people-stat-icon people-stat-icon--approved"><i class="la la-user-check" aria-hidden="true"></i></span>
            <div><div class="people-stat-label">Approved</div><div class="people-stat-value">{{ $statusCounts->get(\App\Models\Person::STATUS_APPROVED, 0) }}</div><div class="people-stat-note">Active approved accounts</div></div>
        </div>
    </div>

    <section class="people-table-panel" aria-labelledby="people-table-heading">
        <h2 class="people-table-title" id="people-table-heading">Directory</h2>
        <p class="people-table-subtitle">Search, sort and manage everyone registered in the system.</p>
        <form class="people-filters" method="GET" action="{{ url($crud->route) }}">
            <div>
                <label for="people-role-filter">Role</label>
                <select id="people-role-filter" name="role_id" class="form-select">
                    <option value="">All roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) request()->query('role_id') === (string) $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="people-account-filter">Account</label>
                <select id="people-account-filter" name="account_status" class="form-select">
                    <option value="">All account statuses</option>
                    @foreach (\App\Models\Person::STATUSES as $status => $label)
                        <option value="{{ $status }}" @selected(request()->query('account_status') === $status)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
