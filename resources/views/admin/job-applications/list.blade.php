@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .apps-workspace { max-width: 1600px; margin: 0 auto; color: #263d38; }
    .apps-hero { position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: space-between; gap: 1.5rem; padding: 2rem; border-radius: .75rem; background: linear-gradient(115deg, #193e37, #28624f 68%, #4f7650); box-shadow: 0 14px 34px rgba(25, 62, 55, .18); color: #fff; }
    .apps-hero::after { position: absolute; inset: 0 0 0 auto; width: 34%; background: repeating-linear-gradient(135deg, rgba(255,255,255,.035) 0 1px, transparent 1px 13px); content: ''; pointer-events: none; }
    .apps-hero > * { position: relative; z-index: 1; }
    .apps-eyebrow { color: #d3dd9b; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    .apps-hero h1 { margin: .55rem 0 .4rem; color: #fff; font-size: 2rem; font-weight: 750; }
    .apps-hero p { margin: 0; color: #d7e5df; font-size: .92rem; }
    .apps-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .apps-stat { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; padding: 1.15rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 7px 22px rgba(38, 61, 56, .055); }
    .apps-stat-icon { display: grid; place-items: center; flex: 0 0 2.65rem; width: 2.65rem; height: 2.65rem; border-radius: .6rem; background: #e4f2e8; color: #247449; font-size: 1.25rem; }
    .apps-stat-icon--shortlisted { background: #fff1da; color: #a76b13; }
    .apps-stat-icon--total { background: #e8edf0; color: #526772; }
    .apps-stat-label { margin: .1rem 0 .3rem; color: #6d7f78; font-size: .8rem; font-weight: 650; }
    .apps-stat-value { color: #263d38; font-size: 1.55rem; font-weight: 750; line-height: 1.2; }
    .apps-stat-note { margin-top: .3rem; color: #84928c; font-size: .75rem; }
    .apps-table-panel { min-width: 0; padding: 1.3rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 9px 26px rgba(38, 61, 56, .06); }
    .apps-table-title { margin: 0; color: #263d38; font-size: 1.1rem; font-weight: 750; }
    .apps-table-subtitle { margin: .3rem 0 1rem; color: #74837d; font-size: .85rem; }
    .apps-workspace .datatable-header h1 { display: none; }
    .apps-workspace .datatable-header { min-height: 1.5rem; color: #74837d; font-size: .8rem; }
    .apps-workspace .datatable-header p { margin-left: 0 !important; }
    .apps-workspace .datatable-search-input { border: 1px solid #dfe7df; border-radius: .5rem; background: #f8faf7; }
    .apps-workspace .crud-table { overflow: hidden; border: 1px solid #e8ede7 !important; border-radius: .5rem !important; box-shadow: none !important; }
    .apps-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #e5ebe4; background: #f5f8f3; color: #687a72; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .apps-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1ec; background: #fff; color: #3b5048; font-size: .85rem; vertical-align: middle; }
    .apps-workspace .crud-table tbody tr:hover td { background: #f8faf6; }
    .apps-workspace .crud-table tfoot { display: none; }
    .apps-workspace .crud-table .btn { margin: .1rem; }
    .apps-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 760px) {
        .apps-hero { align-items: flex-start; flex-direction: column; padding: 1.5rem; }
        .apps-hero h1 { font-size: 1.7rem; }
        .apps-stats { grid-template-columns: 1fr; gap: .65rem; }
        .apps-stat { padding: 1rem; }
        .apps-table-panel { padding: 1rem; }
    }
</style>
@endpush

@section('content')
@php
    $statusCounts = $statusCounts ?? collect();
    $newCount = (int) $statusCounts->get(\App\Models\JobApplication::STATUS_NEW, 0);
    $shortlistedCount = (int) $statusCounts->get('shortlisted', 0);
    $totalCount = $statusCounts->sum();
@endphp

<div class="apps-workspace" bp-section="crud-operation-list">
    <header class="apps-hero">
        <div>
            <div class="apps-eyebrow"><i class="la la-file-alt" aria-hidden="true"></i> Careers</div>
            <h1>Job applications</h1>
            <p>Review applications submitted through the public Jobs page.</p>
        </div>
    </header>

    <div class="apps-stats" aria-label="Job application summary">
        <div class="apps-stat">
            <span class="apps-stat-icon"><i class="la la-inbox" aria-hidden="true"></i></span>
            <div>
                <div class="apps-stat-label">New applications</div>
                <div class="apps-stat-value">{{ $newCount }}</div>
                <div class="apps-stat-note">Awaiting review</div>
            </div>
        </div>
        <div class="apps-stat">
            <span class="apps-stat-icon apps-stat-icon--shortlisted"><i class="la la-star" aria-hidden="true"></i></span>
            <div>
                <div class="apps-stat-label">Shortlisted</div>
                <div class="apps-stat-value">{{ $shortlistedCount }}</div>
                <div class="apps-stat-note">Candidates to follow up</div>
            </div>
        </div>
        <div class="apps-stat">
            <span class="apps-stat-icon apps-stat-icon--total"><i class="la la-file-alt" aria-hidden="true"></i></span>
            <div>
                <div class="apps-stat-label">Total applications</div>
                <div class="apps-stat-value">{{ $totalCount }}</div>
                <div class="apps-stat-note">Across all statuses</div>
            </div>
        </div>
    </div>

    <section class="apps-table-panel" aria-labelledby="apps-table-heading">
        <h2 class="apps-table-title" id="apps-table-heading">Applications</h2>
        <p class="apps-table-subtitle">Open an application to read the cover letter and download the CV. Search or sort the list below.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
