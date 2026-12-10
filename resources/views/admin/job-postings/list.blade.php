@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .jobs-workspace { max-width: 1600px; margin: 0 auto; color: #263d38; }
    .jobs-hero { position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: space-between; gap: 1.5rem; padding: 2rem; border-radius: .75rem; background: linear-gradient(115deg, #193e37, #28624f 68%, #4f7650); box-shadow: 0 14px 34px rgba(25, 62, 55, .18); color: #fff; }
    .jobs-hero::after { position: absolute; inset: 0 0 0 auto; width: 34%; background: repeating-linear-gradient(135deg, rgba(255,255,255,.035) 0 1px, transparent 1px 13px); content: ''; pointer-events: none; }
    .jobs-hero > * { position: relative; z-index: 1; }
    .jobs-eyebrow { color: #d3dd9b; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    .jobs-hero h1 { margin: .55rem 0 .4rem; color: #fff; font-size: 2rem; font-weight: 750; }
    .jobs-hero p { margin: 0; color: #d7e5df; font-size: .92rem; }
    .jobs-hero-cta { white-space: nowrap; }
    .jobs-hero-cta .btn { border: 0; border-radius: .6rem; background: rgba(255,255,255,.92); color: #1e4636; font-weight: 700; }
    .jobs-hero-cta .btn:hover { background: #fff; color: #143227; }
    .jobs-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .jobs-stat { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; padding: 1.15rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 7px 22px rgba(38, 61, 56, .055); }
    .jobs-stat-icon { display: grid; place-items: center; flex: 0 0 2.65rem; width: 2.65rem; height: 2.65rem; border-radius: .6rem; background: #e4f2e8; color: #247449; font-size: 1.25rem; }
    .jobs-stat-icon--inactive { background: #fff1da; color: #a76b13; }
    .jobs-stat-icon--total { background: #e8edf0; color: #526772; }
    .jobs-stat-label { margin: .1rem 0 .3rem; color: #6d7f78; font-size: .8rem; font-weight: 650; }
    .jobs-stat-value { color: #263d38; font-size: 1.55rem; font-weight: 750; line-height: 1.2; }
    .jobs-stat-note { margin-top: .3rem; color: #84928c; font-size: .75rem; }
    .jobs-table-panel { min-width: 0; padding: 1.3rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 9px 26px rgba(38, 61, 56, .06); }
    .jobs-table-title { margin: 0; color: #263d38; font-size: 1.1rem; font-weight: 750; }
    .jobs-table-subtitle { margin: .3rem 0 1rem; color: #74837d; font-size: .85rem; }
    .jobs-workspace .datatable-header h1 { display: none; }
    .jobs-workspace .datatable-header { min-height: 1.5rem; color: #74837d; font-size: .8rem; }
    .jobs-workspace .datatable-header p { margin-left: 0 !important; }
    .jobs-workspace .datatable-search-input { border: 1px solid #dfe7df; border-radius: .5rem; background: #f8faf7; }
    .jobs-workspace .crud-table { overflow: hidden; border: 1px solid #e8ede7 !important; border-radius: .5rem !important; box-shadow: none !important; }
    .jobs-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #e5ebe4; background: #f5f8f3; color: #687a72; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .jobs-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1ec; background: #fff; color: #3b5048; font-size: .85rem; vertical-align: middle; }
    .jobs-workspace .crud-table tbody tr:hover td { background: #f8faf6; }
    .jobs-workspace .crud-table tfoot { display: none; }
    .jobs-workspace .crud-table .btn { margin: .1rem; }
    .jobs-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 760px) {
        .jobs-hero { align-items: flex-start; flex-direction: column; padding: 1.5rem; }
        .jobs-hero h1 { font-size: 1.7rem; }
        .jobs-stats { grid-template-columns: 1fr; gap: .65rem; }
        .jobs-stat { padding: 1rem; }
        .jobs-table-panel { padding: 1rem; }
    }
</style>
@endpush

@section('content')
@php
    $statusCounts = $statusCounts ?? collect();
    $openCount = (int) ($openCount ?? 0);
    $inactiveCount = (int) $statusCounts->get(0, 0);
    $totalCount = $statusCounts->sum();
@endphp

<div class="jobs-workspace" bp-section="crud-operation-list">
    <header class="jobs-hero">
        <div>
            <div class="jobs-eyebrow"><i class="la la-briefcase" aria-hidden="true"></i> Careers</div>
            <h1>Job postings</h1>
            <p>Create and manage the vacancies shown on the public Jobs page.</p>
        </div>
        @if ($crud->hasAccess('create'))
            <div class="jobs-hero-cta">
                <a href="{{ url($crud->route.'/create') }}" class="btn">
                    <i class="la la-plus" aria-hidden="true"></i> Add job posting
                </a>
            </div>
        @endif
    </header>

    <div class="jobs-stats" aria-label="Job posting summary">
        <div class="jobs-stat">
            <span class="jobs-stat-icon"><i class="la la-check-circle" aria-hidden="true"></i></span>
            <div>
                <div class="jobs-stat-label">Open vacancies</div>
                <div class="jobs-stat-value">{{ $openCount }}</div>
                <div class="jobs-stat-note">Visible on the public Jobs page</div>
            </div>
        </div>
        <div class="jobs-stat">
            <span class="jobs-stat-icon jobs-stat-icon--inactive"><i class="la la-pause-circle" aria-hidden="true"></i></span>
            <div>
                <div class="jobs-stat-label">Inactive</div>
                <div class="jobs-stat-value">{{ $inactiveCount }}</div>
                <div class="jobs-stat-note">Hidden from the public site</div>
            </div>
        </div>
        <div class="jobs-stat">
            <span class="jobs-stat-icon jobs-stat-icon--total"><i class="la la-briefcase" aria-hidden="true"></i></span>
            <div>
                <div class="jobs-stat-label">Total postings</div>
                <div class="jobs-stat-value">{{ $totalCount }}</div>
                <div class="jobs-stat-note">Across all statuses</div>
            </div>
        </div>
    </div>

    <section class="jobs-table-panel" aria-labelledby="jobs-table-heading">
        <h2 class="jobs-table-title" id="jobs-table-heading">Vacancies</h2>
        <p class="jobs-table-subtitle">Review titles, locations, employment types and deadlines. Search or sort the list below.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
