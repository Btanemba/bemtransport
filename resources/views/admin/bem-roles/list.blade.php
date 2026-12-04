@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .roles-workspace {
        --role-ink: #263a3c;
        --role-muted: #6d8181;
        --role-border: #e2eae8;
        max-width: 1600px;
        margin: 0 auto;
        color: var(--role-ink);
    }
    .roles-hero { position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: space-between; gap: 1.5rem; padding: 2rem; border-radius: .75rem; background: linear-gradient(115deg, #263d3d, #376361 68%, #607a5d); box-shadow: 0 14px 34px rgba(38, 61, 61, .18); color: #fff; }
    .roles-hero::after { position: absolute; inset: 0 0 0 auto; width: 34%; background: repeating-linear-gradient(135deg, rgba(255,255,255,.035) 0 1px, transparent 1px 13px); content: ''; pointer-events: none; }
    .roles-hero > * { position: relative; z-index: 1; }
    .roles-eyebrow { color: #cce4b3; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    .roles-hero h1 { margin: .55rem 0 .4rem; color: #fff; font-size: 2rem; font-weight: 750; }
    .roles-hero p { margin: 0; color: #d7e5df; font-size: .92rem; }
    .roles-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .roles-stat { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; padding: 1.15rem; border: 1px solid var(--role-border); border-radius: .65rem; background: #fff; box-shadow: 0 7px 22px rgba(38, 58, 60, .055); }
    .roles-stat-icon { display: grid; place-items: center; flex: 0 0 2.65rem; width: 2.65rem; height: 2.65rem; border-radius: .6rem; background: #e2f1e9; color: #247449; font-size: 1.25rem; }
    .roles-stat-icon--admin { background: #fff0dc; color: #9c6414; }
    .roles-stat-icon--custom { background: #e8eff2; color: #476776; }
    .roles-stat-label { margin: .1rem 0 .3rem; color: var(--role-muted); font-size: .8rem; font-weight: 650; }
    .roles-stat-value { color: var(--role-ink); font-size: 1.55rem; font-weight: 750; line-height: 1.2; }
    .roles-stat-note { margin-top: .3rem; color: #849292; font-size: .75rem; }
    .roles-table-panel { min-width: 0; padding: 1.3rem; border: 1px solid var(--role-border); border-radius: .65rem; background: #fff; box-shadow: 0 9px 26px rgba(38, 58, 60, .06); }
    .roles-table-title { margin: 0; color: var(--role-ink); font-size: 1.1rem; font-weight: 750; }
    .roles-table-subtitle { margin: .3rem 0 1rem; color: var(--role-muted); font-size: .85rem; }
    .roles-workspace .datatable-header h1 { display: none; }
    .roles-workspace .datatable-header { min-height: 1.5rem; color: var(--role-muted); font-size: .8rem; }
    .roles-workspace .datatable-header p { margin-left: 0 !important; }
    .roles-workspace .datatable-search-input { border: 1px solid #dfe7e5; border-radius: .5rem; background: #f8faf9; }
    .roles-workspace .crud-table { overflow: hidden; border: 1px solid #e8eeec !important; border-radius: .5rem !important; box-shadow: none !important; }
    .roles-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #e5ebe9; background: #f5f8f6; color: #687b79; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .roles-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1ef; background: #fff; color: #3b504e; font-size: .85rem; vertical-align: middle; }
    .roles-workspace .crud-table tbody tr:hover td { background: #f8faf9; }
    .roles-workspace .crud-table tfoot { display: none; }
    .roles-workspace .crud-table .btn { margin: .1rem; }
    .roles-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 760px) {
        .roles-hero { align-items: flex-start; flex-direction: column; padding: 1.5rem; }
        .roles-hero h1 { font-size: 1.7rem; }
        .roles-stats { grid-template-columns: 1fr; gap: .65rem; }
        .roles-stat { padding: 1rem; }
        .roles-table-panel { padding: 1rem; }
    }
</style>
@endpush

@section('content')
@php
    $totalRoles = (int) ($roleStats->total ?? 0);
    $adminRoles = (int) ($roleStats->admin_count ?? 0);
    $customRoles = max(0, $totalRoles - $adminRoles);
@endphp

<div class="roles-workspace" bp-section="crud-operation-list">
    <header class="roles-hero">
        <div>
            <div class="roles-eyebrow"><i class="la la-shield" aria-hidden="true"></i> Access control</div>
            <h1>Roles</h1>
            <p>Manage the role codes and descriptions used to organize people in the system.</p>
        </div>
    </header>

    <div class="roles-stats" aria-label="Role summary">
        <div class="roles-stat">
            <span class="roles-stat-icon"><i class="la la-users" aria-hidden="true"></i></span>
            <div>
                <div class="roles-stat-label">Total roles</div>
                <div class="roles-stat-value">{{ $totalRoles }}</div>
                <div class="roles-stat-note">Defined in the system</div>
            </div>
        </div>
        <div class="roles-stat">
            <span class="roles-stat-icon roles-stat-icon--admin"><i class="la la-user-secret" aria-hidden="true"></i></span>
            <div>
                <div class="roles-stat-label">Administrator role</div>
                <div class="roles-stat-value">{{ $adminRoles }}</div>
                <div class="roles-stat-note">Protected ADM role</div>
            </div>
        </div>
        <div class="roles-stat">
            <span class="roles-stat-icon roles-stat-icon--custom"><i class="la la-tags" aria-hidden="true"></i></span>
            <div>
                <div class="roles-stat-label">Other roles</div>
                <div class="roles-stat-value">{{ $customRoles }}</div>
                <div class="roles-stat-note">Additional role definitions</div>
            </div>
        </div>
    </div>

    <section class="roles-table-panel" aria-labelledby="roles-table-heading">
        <h2 class="roles-table-title" id="roles-table-heading">Role directory</h2>
        <p class="roles-table-subtitle">Review role codes, names, and descriptions. Search or sort the list below.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
