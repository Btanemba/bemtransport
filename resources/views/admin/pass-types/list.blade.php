@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .pass-workspace { max-width: 1600px; margin: 0 auto; color: #263d38; }
    .pass-hero { position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: space-between; gap: 1.5rem; padding: 2rem; border-radius: .75rem; background: linear-gradient(115deg, #193e37, #28624f 68%, #4f7650); box-shadow: 0 14px 34px rgba(25, 62, 55, .18); color: #fff; }
    .pass-hero::after { position: absolute; inset: 0 0 0 auto; width: 34%; background: repeating-linear-gradient(135deg, rgba(255,255,255,.035) 0 1px, transparent 1px 13px); content: ''; pointer-events: none; }
    .pass-hero > * { position: relative; z-index: 1; }
    .pass-eyebrow { color: #d3dd9b; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    .pass-hero h1 { margin: .55rem 0 .4rem; color: #fff; font-size: 2rem; font-weight: 750; }
    .pass-hero p { margin: 0; color: #d7e5df; font-size: .92rem; }
    .pass-hero-cta { white-space: nowrap; }
    .pass-hero-cta .btn { border: 0; border-radius: .6rem; background: rgba(255,255,255,.92); color: #1e4636; font-weight: 700; }
    .pass-hero-cta .btn:hover { background: #fff; color: #143227; }
    .pass-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .pass-stat { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; padding: 1.15rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 7px 22px rgba(38, 61, 56, .055); }
    .pass-stat-icon { display: grid; place-items: center; flex: 0 0 2.65rem; width: 2.65rem; height: 2.65rem; border-radius: .6rem; background: #e4f2e8; color: #247449; font-size: 1.25rem; }
    .pass-stat-icon--inactive { background: #fff1da; color: #a76b13; }
    .pass-stat-icon--total { background: #e8edf0; color: #526772; }
    .pass-stat-label { margin: .1rem 0 .3rem; color: #6d7f78; font-size: .8rem; font-weight: 650; }
    .pass-stat-value { color: #263d38; font-size: 1.55rem; font-weight: 750; line-height: 1.2; }
    .pass-stat-note { margin-top: .3rem; color: #84928c; font-size: .75rem; }
    .pass-table-panel { min-width: 0; padding: 1.3rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 9px 26px rgba(38, 61, 56, .06); }
    .pass-table-title { margin: 0; color: #263d38; font-size: 1.1rem; font-weight: 750; }
    .pass-table-subtitle { margin: .3rem 0 1rem; color: #74837d; font-size: .85rem; }
    .pass-workspace .datatable-header h1 { display: none; }
    .pass-workspace .datatable-header { min-height: 1.5rem; color: #74837d; font-size: .8rem; }
    .pass-workspace .datatable-header p { margin-left: 0 !important; }
    .pass-workspace .datatable-search-input { border: 1px solid #dfe7df; border-radius: .5rem; background: #f8faf7; }
    .pass-workspace .crud-table { overflow: hidden; border: 1px solid #e8ede7 !important; border-radius: .5rem !important; box-shadow: none !important; }
    .pass-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #e5ebe4; background: #f5f8f3; color: #687a72; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .pass-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1ec; background: #fff; color: #3b5048; font-size: .85rem; vertical-align: middle; }
    .pass-workspace .crud-table tbody tr:hover td { background: #f8faf6; }
    .pass-workspace .crud-table tfoot { display: none; }
    .pass-workspace .crud-table .btn { margin: .1rem; }
    .pass-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 760px) {
        .pass-hero { align-items: flex-start; flex-direction: column; padding: 1.5rem; }
        .pass-hero h1 { font-size: 1.7rem; }
        .pass-stats { grid-template-columns: 1fr; gap: .65rem; }
        .pass-stat { padding: 1rem; }
        .pass-table-panel { padding: 1rem; }
    }
</style>
@endpush

@section('content')
@php
    $statusCounts = $statusCounts ?? collect();
    $activeCount = (int) $statusCounts->get(1, 0);
    $inactiveCount = (int) $statusCounts->get(0, 0);
    $totalCount = $statusCounts->sum();
@endphp

<div class="pass-workspace" bp-section="crud-operation-list">
    <header class="pass-hero">
        <div>
            <div class="pass-eyebrow"><i class="la la-ticket" aria-hidden="true"></i> Fare catalog</div>
            <h1>Pass types</h1>
            <p>Manage fares, validity periods, and availability across the transport network.</p>
        </div>
        @if ($crud->hasAccess('create'))
            <div class="pass-hero-cta">
                <a href="{{ url($crud->route.'/create') }}" class="btn">
                    <i class="la la-plus" aria-hidden="true"></i> Add pass type
                </a>
            </div>
        @endif
    </header>

    <div class="pass-stats" aria-label="Pass type summary">
        <div class="pass-stat">
            <span class="pass-stat-icon"><i class="la la-check-circle" aria-hidden="true"></i></span>
            <div>
                <div class="pass-stat-label">Active pass types</div>
                <div class="pass-stat-value">{{ $activeCount }}</div>
                <div class="pass-stat-note">Available to issue</div>
            </div>
        </div>
        <div class="pass-stat">
            <span class="pass-stat-icon pass-stat-icon--inactive"><i class="la la-pause-circle" aria-hidden="true"></i></span>
            <div>
                <div class="pass-stat-label">Inactive</div>
                <div class="pass-stat-value">{{ $inactiveCount }}</div>
                <div class="pass-stat-note">Not currently available</div>
            </div>
        </div>
        <div class="pass-stat">
            <span class="pass-stat-icon pass-stat-icon--total"><i class="la la-ticket" aria-hidden="true"></i></span>
            <div>
                <div class="pass-stat-label">Total pass types</div>
                <div class="pass-stat-value">{{ $totalCount }}</div>
                <div class="pass-stat-note">Across all statuses</div>
            </div>
        </div>
    </div>

    <section class="pass-table-panel" aria-labelledby="pass-table-heading">
        <h2 class="pass-table-title" id="pass-table-heading">Fare catalog</h2>
        <p class="pass-table-subtitle">Compare price, currency, duration, and availability. Search or sort the list below.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
