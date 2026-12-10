@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .passenger-pass-workspace { max-width: 1600px; margin: 0 auto; color: #263d38; }
    .passenger-pass-hero { display: flex; align-items: center; justify-content: space-between; gap: 1.5rem; padding: 1.75rem 2rem; border-radius: .75rem; background: linear-gradient(115deg, #193e37, #28624f 68%, #52796b); color: #fff; box-shadow: 0 12px 30px rgba(25, 62, 55, .16); }
    .passenger-pass-eyebrow { color: #d3dd9b; font-size: .73rem; font-weight: 700; text-transform: uppercase; }
    .passenger-pass-hero h1 { margin: .45rem 0 .35rem; color: #fff; font-size: 1.8rem; font-weight: 750; }
    .passenger-pass-hero p { margin: 0; color: #d7e5df; font-size: .9rem; }
    .passenger-pass-hero .btn { border: 0; border-radius: .5rem; background: #fff; color: #1e4636; font-weight: 700; white-space: nowrap; }
    .passenger-pass-hero .btn:hover { background: #eaf3ec; color: #143227; }
    .passenger-pass-hero-actions { display: flex; align-items: flex-end; gap: .65rem; }
    .passenger-pass-month { min-width: 220px; padding: .6rem .7rem; border: 1px solid rgba(255,255,255,.2); border-radius: .55rem; background: rgba(255,255,255,.1); }
    .passenger-pass-month label { display: block; margin-bottom: .35rem; color: #e0ebe5; font-size: .68rem; font-weight: 700; text-transform: uppercase; }
    .passenger-pass-month-controls { display: flex; gap: .4rem; }
    .passenger-pass-month input { min-width: 0; border: 0; border-radius: .4rem; background: #fff; color: #263d38; }
    .passenger-pass-month button { padding: .4rem .65rem; }
    .passenger-pass-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: .85rem; margin: .9rem 0; }
    .passenger-pass-stat { min-width: 0; padding: 1rem 1.1rem; border: 1px solid #e5ebe4; border-radius: .6rem; background: #fff; box-shadow: 0 5px 18px rgba(38, 61, 56, .05); }
    .passenger-pass-stat-label { margin-bottom: .35rem; color: #6d7f78; font-size: .76rem; font-weight: 650; }
    .passenger-pass-stat-value { color: #263d38; font-size: 1.45rem; font-weight: 750; line-height: 1.2; }
    .passenger-pass-stat--active .passenger-pass-stat-value { color: #247449; }
    .passenger-pass-stat--pending .passenger-pass-stat-value { color: #a76b13; }
    .passenger-pass-stat--scheduled .passenger-pass-stat-value { color: #39738a; }
    .passenger-pass-stat--expired .passenger-pass-stat-value { color: #718078; }
    .passenger-pass-stat--amount .passenger-pass-stat-value { color: #247449; font-size: 1.05rem; }
    .passenger-pass-currency-total { display: block; overflow-wrap: anywhere; }
    .passenger-pass-table-panel { min-width: 0; padding: 1.1rem; border: 1px solid #e5ebe4; border-radius: .65rem; background: #fff; box-shadow: 0 8px 24px rgba(38, 61, 56, .055); }
    .passenger-pass-table-title { margin: 0; color: #263d38; font-size: 1.05rem; font-weight: 750; }
    .passenger-pass-table-subtitle { margin: .25rem 0 .9rem; color: #74837d; font-size: .82rem; }
    .passenger-pass-filters { display: grid; grid-template-columns: minmax(180px, 1fr) minmax(180px, 1fr) auto; align-items: end; gap: .75rem; margin-bottom: .9rem; padding: .8rem; border: 1px solid #e5ebe4; border-radius: .5rem; background: #f8faf7; }
    .passenger-pass-filter label { display: block; margin-bottom: .3rem; color: #687a72; font-size: .72rem; font-weight: 700; }
    .passenger-pass-filter select { min-height: 38px; border: 1px solid #dfe7df; border-radius: .4rem; background: #fff; color: #263d38; }
    .passenger-pass-filter-actions { display: flex; align-items: center; gap: .6rem; }
    .passenger-pass-filter-actions .btn { white-space: nowrap; }
    .passenger-pass-filter-reset { color: #687a72; font-size: .82rem; }
    .passenger-pass-workspace .datatable-header h1 { display: none; }
    .passenger-pass-workspace .datatable-header { min-height: 1.5rem; color: #74837d; font-size: .8rem; }
    .passenger-pass-workspace .datatable-header p { margin-left: 0 !important; }
    .passenger-pass-workspace .datatable-search-input { border: 1px solid #dfe7df; border-radius: .45rem; background: #f8faf7; }
    .passenger-pass-workspace .crud-table { overflow: hidden; border: 1px solid #e8ede7 !important; border-radius: .5rem !important; box-shadow: none !important; }
    .passenger-pass-workspace .crud-table thead th { padding: .8rem .7rem; border-bottom: 1px solid #e5ebe4; background: #f5f8f3; color: #687a72; font-size: .68rem; font-weight: 700; text-transform: uppercase; white-space: nowrap; }
    .passenger-pass-workspace .crud-table tbody td { padding: .8rem .7rem; border-color: #edf1ec; background: #fff; color: #3b5048; font-size: .83rem; vertical-align: middle; }
    .passenger-pass-workspace .crud-table tbody tr:hover td { background: #f8faf6; }
    .passenger-pass-workspace .crud-table tfoot { display: none; }
    .passenger-pass-workspace .crud-table .btn { margin: .1rem; }
    .passenger-pass-workspace .dataTables_wrapper { overflow-x: auto; }
    .passenger-pass-badge { display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .58rem; border-radius: 999px; font-size: .7rem; font-weight: 700; white-space: nowrap; }
    .passenger-pass-badge::before { width: .38rem; height: .38rem; border-radius: 50%; background: currentColor; content: ''; }
    .passenger-pass-badge--paid { background: #e3f7ed; color: #18764d; }
    .passenger-pass-badge--pending { background: #fff4dc; color: #9a6207; }
    .passenger-pass-badge--failed, .passenger-pass-badge--refunded { background: #feebeb; color: #b13636; }
    .passenger-pass-badge--suspended { background: #eaf2ff; color: #3668a6; }
    .passenger-pass-badge--cancelled { background: #eef2f6; color: #53647b; }
    @media (max-width: 1100px) {
        .passenger-pass-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .passenger-pass-hero { align-items: flex-start; flex-direction: column; padding: 1.35rem; }
        .passenger-pass-hero-actions { align-items: stretch; flex-direction: column; width: 100%; }
        .passenger-pass-month { width: 100%; }
        .passenger-pass-stats { grid-template-columns: 1fr 1fr; gap: .55rem; }
        .passenger-pass-stat { padding: .85rem; }
        .passenger-pass-table-panel { padding: .8rem; }
        .passenger-pass-filters { grid-template-columns: 1fr; }
        .passenger-pass-filter-actions { justify-content: flex-start; }
    }
</style>
@endpush

@section('content')
<div class="passenger-pass-workspace" bp-section="crud-operation-list">
    <header class="passenger-pass-hero">
        <div>
            <div class="passenger-pass-eyebrow"><i class="la la-ticket" aria-hidden="true"></i> Passenger services</div>
            <h1>Passenger passes</h1>
            <p>Monitor payment status and pass validity.</p>
        </div>
        <div class="passenger-pass-hero-actions">
            <form class="passenger-pass-month" method="get" action="{{ url($crud->route) }}">
                <label for="passenger-pass-month">Viewing month</label>
                <div class="passenger-pass-month-controls">
                    <input class="form-control" id="passenger-pass-month" type="month" name="month" value="{{ $month->format('Y-m') }}" required>
                    @if ($selectedPassTypeId !== '')
                        <input type="hidden" name="pass_type_id" value="{{ $selectedPassTypeId }}">
                    @endif
                    @if ($selectedStatus !== '')
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif
                    <button class="btn" type="submit">View</button>
                </div>
            </form>
            @if ($crud->hasAccess('create'))
                <a href="{{ url($crud->route.'/create') }}" class="btn">
                    <i class="la la-plus" aria-hidden="true"></i> Add passenger pass
                </a>
            @endif
        </div>
    </header>

    <section class="passenger-pass-stats" aria-label="Passenger pass summary">
        <div class="passenger-pass-stat passenger-pass-stat--active">
            <div class="passenger-pass-stat-label">Active now</div>
            <div class="passenger-pass-stat-value">{{ $activeCount }}</div>
        </div>
        <div class="passenger-pass-stat passenger-pass-stat--pending">
            <div class="passenger-pass-stat-label">Awaiting payment</div>
            <div class="passenger-pass-stat-value">{{ $pendingCount }}</div>
        </div>
        <div class="passenger-pass-stat passenger-pass-stat--scheduled">
            <div class="passenger-pass-stat-label">Scheduled</div>
            <div class="passenger-pass-stat-value">{{ $scheduledCount }}</div>
        </div>
        <div class="passenger-pass-stat passenger-pass-stat--expired">
            <div class="passenger-pass-stat-label">Expired</div>
            <div class="passenger-pass-stat-value">{{ $expiredCount }}</div>
        </div>
        <div class="passenger-pass-stat passenger-pass-stat--amount">
            <div class="passenger-pass-stat-label">Total amount</div>
            <div class="passenger-pass-stat-value">
                @forelse ($totalAmounts as $amount)
                    <span class="passenger-pass-currency-total">{{ $amount->currency }} {{ number_format((float) $amount->total, 2) }}</span>
                @empty
                    <span>0.00</span>
                @endforelse
            </div>
            <div class="passenger-pass-stat-note">Matching records by currency</div>
        </div>
    </section>

    <section class="passenger-pass-table-panel" aria-labelledby="passenger-pass-table-heading">
        <h2 class="passenger-pass-table-title" id="passenger-pass-table-heading">Pass activity</h2>
        <p class="passenger-pass-table-subtitle">Records created in {{ $month->format('F Y') }}. Use filters to narrow the list.</p>
        <form class="passenger-pass-filters" method="get" action="{{ url($crud->route) }}">
            <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
            <div class="passenger-pass-filter">
                <label for="pass-filter">Pass</label>
                <select class="form-select" id="pass-filter" name="pass_type_id">
                    <option value="">All passes</option>
                    @foreach ($passFilterOptions as $passTypeId => $passTypeName)
                        <option value="{{ $passTypeId }}" @selected((string) $selectedPassTypeId === (string) $passTypeId)>{{ $passTypeName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="passenger-pass-filter">
                <label for="status-filter">Status</label>
                <select class="form-select" id="status-filter" name="status">
                    <option value="">All statuses</option>
                    @foreach ($statusOptions as $statusValue => $statusLabel)
                        <option value="{{ $statusValue }}" @selected($selectedStatus === $statusValue)>{{ $statusLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="passenger-pass-filter-actions">
                <button class="btn btn-primary" type="submit"><i class="la la-filter" aria-hidden="true"></i> Apply</button>
                <a class="passenger-pass-filter-reset" href="{{ url($crud->route) . '?' . http_build_query(['month' => $month->format('Y-m')]) }}">Reset</a>
            </div>
        </form>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="false" />
    </section>
</div>
@endsection
