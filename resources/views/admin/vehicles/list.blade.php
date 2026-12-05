@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .fleet-workspace { max-width: 1600px; margin: 0 auto; color: #1d2d44; }
    .fleet-hero { position: relative; overflow: hidden; display: flex; justify-content: space-between; align-items: end; gap: 1.5rem; padding: 2rem; border-radius: 1rem; background: linear-gradient(120deg, #15304b, #1e5f8a 68%, #2a9d8f); box-shadow: 0 16px 38px rgba(21, 48, 75, .18); color: #fff; }
    .fleet-hero::after { position: absolute; right: 3%; top: -9rem; width: 23rem; height: 23rem; border: 2.5rem solid rgba(255,255,255,.055); border-radius: 50%; content: ''; pointer-events: none; }
    .fleet-hero > * { position: relative; z-index: 1; }
    .fleet-eyebrow { color: #a8dadc; font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .fleet-hero h1 { margin: .55rem 0 .4rem; color: #fff; font-size: 2rem; font-weight: 750; }
    .fleet-hero p { margin: 0; color: #cfe3ec; font-size: .92rem; }
    .fleet-hero-cta { white-space: nowrap; }
    .fleet-hero-cta .btn { border: 0; border-radius: .6rem; background: rgba(255,255,255,.92); color: #15304b; font-weight: 700; }
    .fleet-hero-cta .btn:hover { background: #fff; color: #0f2438; }
    .fleet-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .fleet-stat { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; padding: 1.2rem; border: 1px solid #e2e9ef; border-radius: .75rem; background: #fff; box-shadow: 0 7px 22px rgba(21, 48, 75, .055); }
    .fleet-stat-icon { display: grid; place-items: center; flex: 0 0 2.7rem; width: 2.7rem; height: 2.7rem; border-radius: .7rem; background: #e3f2ef; color: #1f776b; font-size: 1.3rem; }
    .fleet-stat-icon--maintenance { background: #fff3dc; color: #a56a13; }
    .fleet-stat-icon--offroad { background: #fff0ed; color: #ba4b3b; }
    .fleet-stat-icon--seats { background: #e7effa; color: #2c5fa8; }
    .fleet-stat-label { margin: .1rem 0 .3rem; color: #64748b; font-size: .8rem; font-weight: 650; }
    .fleet-stat-value { color: #1d2d44; font-size: 1.55rem; font-weight: 750; line-height: 1.2; }
    .fleet-stat-note { margin-top: .3rem; color: #8694a7; font-size: .75rem; }
    .fleet-table-panel { min-width: 0; padding: 1.35rem; border: 1px solid #e2e9ef; border-radius: .75rem; background: #fff; box-shadow: 0 9px 26px rgba(21, 48, 75, .06); }
    .fleet-table-title { margin: 0; color: #1d2d44; font-size: 1.1rem; font-weight: 750; }
    .fleet-table-subtitle { margin: .3rem 0 1rem; color: #718096; font-size: .85rem; }
    .fleet-workspace .datatable-header h1 { display: none; }
    .fleet-workspace .datatable-header { min-height: 1.5rem; color: #718096; font-size: .8rem; }
    .fleet-workspace .datatable-header p { margin-left: 0 !important; }
    .fleet-workspace .datatable-search-input { border: 1px solid #dbe4ec; border-radius: .55rem; background: #f7f9fb; }
    .fleet-workspace .crud-table { overflow: hidden; border: 1px solid #e7edf2 !important; border-radius: .6rem !important; box-shadow: none !important; }
    .fleet-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #e3eaf0; background: #f4f7fa; color: #64748b; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .fleet-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1f5; background: #fff; color: #35445e; font-size: .85rem; vertical-align: middle; }
    .fleet-workspace .crud-table tbody tr:hover td { background: #f6fafc; }
    .fleet-workspace .crud-table tfoot { display: none; }
    .fleet-workspace .crud-table .btn { margin: .1rem; }
    .fleet-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 992px) {
        .fleet-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 760px) {
        .fleet-hero { align-items: flex-start; flex-direction: column; padding: 1.5rem; }
        .fleet-hero h1 { font-size: 1.7rem; }
        .fleet-stats { grid-template-columns: 1fr; gap: .65rem; }
        .fleet-stat { padding: 1rem; }
        .fleet-table-panel { padding: 1rem; }
    }
</style>
@endpush

@section('content')
@php
    $statusCounts = $statusCounts ?? collect();
    $totalSeats = $totalSeats ?? 0;
    $offRoadCount = $statusCounts->get('out_of_service', 0) + $statusCounts->get('retired', 0);
@endphp

<div class="fleet-workspace" bp-section="crud-operation-list">
    <header class="fleet-hero">
        <div>
            <div class="fleet-eyebrow"><i class="la la-bus" aria-hidden="true"></i> Fleet management</div>
            <h1>Vehicles</h1>
            <p>Monitor the BEM Transport fleet, its availability, and compliance at a glance.</p>
        </div>
        @if ($crud->hasAccess('create'))
            <div class="fleet-hero-cta">
                <a href="{{ url($crud->route.'/create') }}" class="btn">
                    <i class="la la-plus" aria-hidden="true"></i> Add vehicle
                </a>
            </div>
        @endif
    </header>

    <div class="fleet-stats" aria-label="Fleet status summary">
        <div class="fleet-stat">
            <span class="fleet-stat-icon"><i class="la la-bus" aria-hidden="true"></i></span>
            <div>
                <div class="fleet-stat-label">Active vehicles</div>
                <div class="fleet-stat-value">{{ $statusCounts->get('active', 0) }}</div>
                <div class="fleet-stat-note">Ready for service</div>
            </div>
        </div>
        <div class="fleet-stat">
            <span class="fleet-stat-icon fleet-stat-icon--maintenance"><i class="la la-wrench" aria-hidden="true"></i></span>
            <div>
                <div class="fleet-stat-label">In maintenance</div>
                <div class="fleet-stat-value">{{ $statusCounts->get('in_maintenance', 0) }}</div>
                <div class="fleet-stat-note">Temporarily in the workshop</div>
            </div>
        </div>
        <div class="fleet-stat">
            <span class="fleet-stat-icon fleet-stat-icon--offroad"><i class="la la-ban" aria-hidden="true"></i></span>
            <div>
                <div class="fleet-stat-label">Off the road</div>
                <div class="fleet-stat-value">{{ $offRoadCount }}</div>
                <div class="fleet-stat-note">Out of service or retired</div>
            </div>
        </div>
        <div class="fleet-stat">
            <span class="fleet-stat-icon fleet-stat-icon--seats"><i class="la la-chair" aria-hidden="true"></i></span>
            <div>
                <div class="fleet-stat-label">Active seating</div>
                <div class="fleet-stat-value">{{ number_format($totalSeats) }}</div>
                <div class="fleet-stat-note">Total seats across active vehicles</div>
            </div>
        </div>
    </div>

    <section class="fleet-table-panel" aria-labelledby="fleet-table-heading">
        <h2 class="fleet-table-title" id="fleet-table-heading">Fleet inventory</h2>
        <p class="fleet-table-subtitle">Search and sort vehicles by number, plate, make, model, type, or status.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
