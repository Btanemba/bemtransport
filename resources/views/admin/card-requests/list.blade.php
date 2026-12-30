@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .requests-workspace { max-width: 1600px; margin: 0 auto; color: #1b2c47; }
    .requests-hero { position: relative; overflow: hidden; display: flex; justify-content: space-between; align-items: end; gap: 1.5rem; padding: clamp(1.5rem, 3vw, 2.4rem); border-radius: 1.3rem; background: linear-gradient(120deg, #102746, #1d4872 65%, #186b71); box-shadow: 0 16px 40px rgba(17, 44, 75, .2); color: #fff; }
    .requests-hero::after { position: absolute; right: 4%; top: -8rem; width: 23rem; height: 23rem; border: 3rem solid rgba(255,255,255,.04); border-radius: 50%; content: ''; pointer-events: none; }
    .requests-hero > * { position: relative; z-index: 1; }
    .requests-eyebrow { color: #a7dce0; font-size: .73rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
    .requests-hero h1 { margin: .55rem 0 .45rem; color: #fff; font-size: clamp(1.65rem, 3vw, 2.3rem); font-weight: 750; letter-spacing: -.03em; }
    .requests-hero p { margin: 0; color: #c9dbe8; font-size: .92rem; }
    .requests-month { min-width: 230px; padding: .85rem; border: 1px solid rgba(255,255,255,.18); border-radius: .9rem; background: rgba(255,255,255,.09); }
    .requests-month label { display: block; margin-bottom: .45rem; color: #d3e6ee; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .requests-month-controls { display: flex; gap: .5rem; }
    .requests-month input { min-width: 0; border: 0; border-radius: .55rem; background: #fff; color: #1b2c47; }
    .requests-month button { border: 0; border-radius: .55rem; padding: .55rem .85rem; background: #7de1d6; color: #123d48; font-weight: 700; }
    .requests-month button:hover { background: #a3f0e7; }
    .requests-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; margin: 1rem 0; }
    .requests-stat { display: flex; gap: 1rem; align-items: start; min-width: 0; padding: 1.3rem; border: 1px solid #e6edf4; border-radius: 1rem; background: #fff; box-shadow: 0 8px 26px rgba(20, 42, 68, .06); }
    .requests-stat-icon { display: grid; place-items: center; flex: 0 0 2.8rem; height: 2.8rem; border-radius: .85rem; font-size: 1.35rem; background: #eaf2ff; color: #3468ad; }
    .requests-stat-icon--pending { background: #fff5df; color: #a96d0b; }
    .requests-stat-icon--cash { background: #e3f8f2; color: #16846d; }
    .requests-stat-label { margin: .05rem 0 .35rem; color: #6b7b90; font-size: .8rem; font-weight: 600; }
    .requests-stat-value { color: #172d4a; font-size: 1.55rem; font-weight: 750; line-height: 1.2; overflow-wrap: anywhere; }
    .requests-stat-note { margin-top: .35rem; color: #7c8b9b; font-size: .75rem; }
    .requests-table-panel { padding: clamp(1rem, 2vw, 1.6rem); border: 1px solid #e6edf4; border-radius: 1rem; background: #fff; box-shadow: 0 10px 30px rgba(20, 42, 68, .07); }
    .requests-table-title { margin: 0; font-size: 1.1rem; font-weight: 750; color: #1b304d; }
    .requests-table-subtitle { margin: .3rem 0 1rem; color: #728198; font-size: .85rem; }
    .requests-workspace .datatable-header h1 { display: none; }
    .requests-workspace .datatable-header { min-height: 1.5rem; color: #718198; font-size: .8rem; }
    .requests-workspace .datatable-header p { margin-left: 0 !important; }
    .requests-workspace .datatable-search-input { border: 1px solid #dde7f1; border-radius: .7rem; background-color: #f8fafc; }
    .requests-workspace .crud-table { border: 1px solid #edf1f6 !important; border-radius: .8rem !important; box-shadow: none !important; overflow: hidden; }
    .requests-workspace .crud-table thead th { padding: 1rem .85rem; border-bottom: 1px solid #e8eef5; background: #f6f9fc; color: #718198; font-size: .7rem; font-weight: 700; letter-spacing: .045em; text-transform: uppercase; }
    .requests-workspace .crud-table tbody td { padding: 1rem .85rem; border-color: #edf1f6; background: #fff; color: #34445c; font-size: .86rem; }
    .requests-workspace .crud-table tbody tr:hover td { background: #f8fbff; }
    .requests-workspace .crud-table tfoot { display: none; }
    .requests-workspace .crud-table .btn { margin: .15rem; }
    .request-avatar { display: inline-grid; place-items: center; width: 2.7rem; height: 2.7rem; border-radius: .8rem; object-fit: cover; background: #e6effc; color: #3567a3; font-weight: 700; }
    .request-badge { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .65rem; border-radius: 999px; font-size: .72rem; font-weight: 700; white-space: nowrap; background: #eef2f6; color: #53647b; }
    .request-badge::before { width: .4rem; height: .4rem; border-radius: 50%; background: currentColor; content: ''; }
    .request-badge--pending, .request-badge--unpaid { background: #fff4dc; color: #9a6207; }
    .request-badge--approved, .request-badge--paid { background: #e3f7ed; color: #18764d; }
    .request-badge--rejected { background: #feebeb; color: #b13636; }
    .request-badge--exempt { background: #eaf2ff; color: #3668a6; }
    @media (max-width: 900px) { .requests-hero { align-items: start; flex-direction: column; } .requests-stats { grid-template-columns: 1fr; } }
    @media (max-width: 480px) { .requests-month { width: 100%; } .requests-hero { border-radius: 1rem; } }
</style>
@endpush

@section('content')
<div class="requests-workspace" bp-section="crud-operation-list">
    <div class="requests-hero">
        <div>
            <div class="requests-eyebrow"><i class="la la-id-card" aria-hidden="true"></i> Passenger services</div>
            <h1>Card requests</h1>
            <p>Review applications and keep track of cash received.</p>
        </div>
        <form class="requests-month" method="get" action="{{ url($crud->route) }}">
            <label for="request-month">Viewing month</label>
            <div class="requests-month-controls">
                <input class="form-control" id="request-month" type="month" name="month" value="{{ $month->format('Y-m') }}" required>
                <button type="submit">View</button>
            </div>
        </form>
    </div>

    <div class="requests-stats">
        <div class="requests-stat">
            <span class="requests-stat-icon"><i class="la la-clipboard-list" aria-hidden="true"></i></span>
            <div><div class="requests-stat-label">Requests in {{ $month->format('F Y') }}</div><div class="requests-stat-value">{{ $counts->sum() }}</div><div class="requests-stat-note">Based on request date</div></div>
        </div>
        <div class="requests-stat">
            <span class="requests-stat-icon requests-stat-icon--pending"><i class="la la-hourglass-half" aria-hidden="true"></i></span>
            <div><div class="requests-stat-label">Pending review</div><div class="requests-stat-value">{{ $counts->get('pending', 0) }}</div><div class="requests-stat-note">Requests from this month</div></div>
        </div>
        <div class="requests-stat">
            <span class="requests-stat-icon requests-stat-icon--cash"><i class="la la-wallet" aria-hidden="true"></i></span>
            <div>
                <div class="requests-stat-label">Cash received in {{ $month->format('F Y') }}</div>
                <div class="requests-stat-value">
                    @forelse ($cashTotals as $cash)
                        <div>{{ $cash->currency }} {{ number_format((float) $cash->total, 2) }}</div>
                    @empty
                        <span class="fs-5">No cash recorded</span>
                    @endforelse
                </div>
                <div class="requests-stat-note">Confirmed cash payments by payment date</div>
            </div>
        </div>
    </div>

    <section class="requests-table-panel" aria-labelledby="requests-table-heading">
        <h2 class="requests-table-title" id="requests-table-heading">Request activity</h2>
        <p class="requests-table-subtitle">Applications submitted in {{ $month->format('F Y') }}. Search or sort the list below.</p>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="false" />
    </section>
</div>
@endsection

@push('after_scripts')
    <script>
        let cardRequestConfirmationOpen = false;

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.matches('.js-reject-card-request-form')) return;

            event.preventDefault();
            if (cardRequestConfirmationOpen) return;

            const error = form.querySelector('.reject-card-request-error');
            if (typeof swal !== 'function') {
                error.hidden = false;
                console.error('The card request rejection confirmation dialog could not be loaded.');
                return;
            }

            cardRequestConfirmationOpen = true;
            swal({
                title: 'Reject this bus card request?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                buttons: {
                    cancel: 'Cancel',
                    confirm: 'Reject request'
                },
                dangerMode: true
            }).then(function (confirmed) {
                if (confirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                } else {
                    cardRequestConfirmationOpen = false;
                }
            }).catch(function (error) {
                cardRequestConfirmationOpen = false;
                form.querySelector('.reject-card-request-error').hidden = false;
                console.error('The card request rejection confirmation dialog failed.', error);
            });
        });
    </script>
@endpush
