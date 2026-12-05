@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .rfid-workspace { max-width: 1600px; margin: 0 auto; color: #173a42; }
    .rfid-hero { position: relative; overflow: hidden; display: flex; justify-content: space-between; align-items: end; gap: 1.5rem; padding: 2rem; border-radius: 1rem; background: linear-gradient(120deg, #123f48, #176b70 68%, #258a77); box-shadow: 0 16px 38px rgba(18, 63, 72, .18); color: #fff; }
    .rfid-hero::after { position: absolute; right: 3%; top: -9rem; width: 23rem; height: 23rem; border: 2.5rem solid rgba(255,255,255,.055); border-radius: 50%; content: ''; pointer-events: none; }
    .rfid-hero > * { position: relative; z-index: 1; }
    .rfid-eyebrow { color: #a9e3d8; font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .rfid-hero h1 { margin: .55rem 0 .4rem; color: #fff; font-size: 2rem; font-weight: 750; }
    .rfid-hero p { margin: 0; color: #d0e6e5; font-size: .92rem; }
    .rfid-hero-cta { white-space: nowrap; }
    .rfid-hero-cta .btn { border: 0; border-radius: .6rem; background: rgba(255,255,255,.92); color: #123f48; font-weight: 700; }
    .rfid-hero-cta .btn:hover { background: #fff; color: #0c2d34; }
    .rfid-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .rfid-stat { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; padding: 1.2rem; border: 1px solid #e3eceb; border-radius: .75rem; background: #fff; box-shadow: 0 7px 22px rgba(23, 58, 66, .055); }
    .rfid-stat-icon { display: grid; place-items: center; flex: 0 0 2.7rem; width: 2.7rem; height: 2.7rem; border-radius: .7rem; background: #e4f4f1; color: #17776e; font-size: 1.3rem; }
    .rfid-stat-icon--unassigned { background: #fff3dc; color: #a56a13; }
    .rfid-stat-icon--attention { background: #fff0ed; color: #ba4b3b; }
    .rfid-stat-label { margin: .1rem 0 .3rem; color: #657b7d; font-size: .8rem; font-weight: 650; }
    .rfid-stat-value { color: #173a42; font-size: 1.55rem; font-weight: 750; line-height: 1.2; }
    .rfid-stat-note { margin-top: .3rem; color: #819294; font-size: .75rem; }
    .rfid-table-panel { min-width: 0; padding: 1.35rem; border: 1px solid #e3eceb; border-radius: .75rem; background: #fff; box-shadow: 0 9px 26px rgba(23, 58, 66, .06); }
    .rfid-table-title { margin: 0; color: #173a42; font-size: 1.1rem; font-weight: 750; }
    .rfid-table-subtitle { margin: .3rem 0 1rem; color: #718486; font-size: .85rem; }
    .rfid-workspace .datatable-header h1 { display: none; }
    .rfid-workspace .datatable-header { min-height: 1.5rem; color: #718486; font-size: .8rem; }
    .rfid-workspace .datatable-header p { margin-left: 0 !important; }
    .rfid-workspace .datatable-search-input { border: 1px solid #dce8e7; border-radius: .55rem; background: #f7faf9; }
    .rfid-workspace .crud-table { overflow: hidden; border: 1px solid #e8efee !important; border-radius: .6rem !important; box-shadow: none !important; }
    .rfid-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #e5edec; background: #f4f8f7; color: #637a7b; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .rfid-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf2f1; background: #fff; color: #354e51; font-size: .85rem; vertical-align: middle; }
    .rfid-workspace .crud-table tbody tr:hover td { background: #f7fbfa; }
    .rfid-workspace .crud-table tfoot { display: none; }
    .rfid-workspace .crud-table .btn { margin: .1rem; }
    .rfid-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 760px) {
        .rfid-hero { align-items: flex-start; flex-direction: column; padding: 1.5rem; }
        .rfid-hero h1 { font-size: 1.7rem; }
        .rfid-stats { grid-template-columns: 1fr; gap: .65rem; }
        .rfid-stat { padding: 1rem; }
        .rfid-table-panel { padding: 1rem; }
    }
</style>
@endpush

@section('content')
@php
    $statusCounts = $statusCounts ?? collect();
    $attentionCount = $statusCounts->get('blocked', 0)
        + $statusCounts->get('lost', 0)
        + $statusCounts->get('stolen', 0);
@endphp

<div class="rfid-workspace" bp-section="crud-operation-list">
    <header class="rfid-hero">
        <div>
            <div class="rfid-eyebrow"><i class="la la-id-card" aria-hidden="true"></i> Fleet access</div>
            <h1>Bus Cards</h1>
            <p>Track card assignments and quickly review cards that need attention.</p>
        </div>
        @if ($crud->hasAccess('create'))
            <div class="rfid-hero-cta">
                <a href="{{ url($crud->route.'/create') }}" class="btn">
                    <i class="la la-plus" aria-hidden="true"></i> Add Bus Transport Card
                </a>
            </div>
        @endif
    </header>

    <div class="rfid-stats" aria-label="Card status summary">
        <div class="rfid-stat">
            <span class="rfid-stat-icon"><i class="la la-address-card" aria-hidden="true"></i></span>
            <div>
                <div class="rfid-stat-label">Active cards</div>
                <div class="rfid-stat-value">{{ $statusCounts->get('active', 0) }}</div>
                <div class="rfid-stat-note">Currently assigned and usable</div>
            </div>
        </div>
        <div class="rfid-stat">
            <span class="rfid-stat-icon rfid-stat-icon--unassigned"><i class="la la-id-card-o" aria-hidden="true"></i></span>
            <div>
                <div class="rfid-stat-label">Unassigned</div>
                <div class="rfid-stat-value">{{ $statusCounts->get('unassigned', 0) }}</div>
                <div class="rfid-stat-note">Available for allocation</div>
            </div>
        </div>
        <div class="rfid-stat">
            <span class="rfid-stat-icon rfid-stat-icon--attention"><i class="la la-exclamation-triangle" aria-hidden="true"></i></span>
            <div>
                <div class="rfid-stat-label">Needs attention</div>
                <div class="rfid-stat-value">{{ $attentionCount }}</div>
                <div class="rfid-stat-note">Blocked, lost, or stolen</div>
            </div>
        </div>
    </div>

    <section class="rfid-table-panel" aria-labelledby="rfid-table-heading">
        <h2 class="rfid-table-title" id="rfid-table-heading">Card inventory</h2>
        <p class="rfid-table-subtitle">Search and sort cards by passenger, card number, issue date, or status.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
