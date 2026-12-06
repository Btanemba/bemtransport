@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .assignments-workspace { max-width: 1600px; margin: 0 auto; color: #233447; }
    .assignments-heading { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem; border-radius: .5rem; background: #193b50; color: #fff; }
    .assignments-heading h1 { margin: 0; color: #fff; font-size: 1.6rem; font-weight: 700; }
    .assignments-heading .btn { flex-shrink: 0; background: #fff; border-color: #fff; color: #193b50; font-weight: 700; }
    .assignments-table-panel { min-width: 0; margin-top: 1rem; padding: 1.35rem; border: 1px solid #e1e9ed; border-radius: .5rem; background: #fff; }
    .assignments-table-title { margin: 0 0 1rem; color: #233447; font-size: 1.1rem; font-weight: 700; }
    .assignments-workspace .datatable-header h1 { display: none; }
    .assignments-workspace .datatable-header { min-height: 1.5rem; color: #667886; font-size: .8rem; }
    .assignments-workspace .datatable-header p { margin-left: 0 !important; }
    .assignments-workspace .datatable-search-input { border: 1px solid #dbe5e8; border-radius: .4rem; background: #f7faf9; }
    .assignments-workspace .crud-table { overflow: hidden; border: 1px solid #e5ecee !important; border-radius: .4rem !important; box-shadow: none !important; }
    .assignments-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #dce8e7; background: #eef5f3; color: #526b70; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .assignments-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1f2; background: #fff; color: #354b59; font-size: .85rem; vertical-align: middle; }
    .assignments-workspace .crud-table tbody tr:hover td { background: #f5faf8; }
    .assignments-workspace .crud-table tfoot { display: none; }
    .assignments-workspace .crud-table .btn { margin: .1rem; }
    .assignments-workspace .dataTables_wrapper { overflow-x: auto; }
    .assignments-workspace .person-cell { display: inline-flex; align-items: center; gap: .7rem; }
    .assignments-workspace .person-avatar { display: inline-grid; place-items: center; flex: 0 0 2.7rem; width: 2.7rem; height: 2.7rem; border-radius: 50%; object-fit: cover; box-shadow: 0 0 0 2px #fff, 0 2px 6px rgba(20, 42, 68, .18); }
    .assignments-workspace .person-avatar--initials { background: #1d5b68; color: #fff; font-size: .85rem; font-weight: 700; }
    .assignments-workspace .person-cell-name { display: block; color: #1b304d; font-weight: 650; line-height: 1.25; }
    .assignments-workspace .person-cell-sub { display: block; margin-top: .1rem; color: #7c8b9b; font-size: .78rem; }
    @media (max-width: 760px) {
        .assignments-heading, .assignments-table-panel { padding: 1rem; }
        .assignments-heading h1 { font-size: 1.35rem; }
    }
</style>
@endpush

@section('content')
<div class="assignments-workspace" bp-section="crud-operation-list">
    <header class="assignments-heading">
        <h1>Driver Assignments</h1>
        @if ($crud->hasAccess('create'))
            <a href="{{ url($crud->route.'/create') }}" class="btn">
                <i class="la la-plus" aria-hidden="true"></i> Add driver assignment
            </a>
        @endif
    </header>

    <section class="assignments-table-panel" aria-labelledby="assignments-table-heading">
        <h2 class="assignments-table-title" id="assignments-table-heading">Assignments list</h2>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
