@extends(backpack_view('blank'))

@push('crud_list_styles')
<style>
    .transport-workspace { max-width: 1600px; margin: 0 auto; color: #233447; }
    .transport-heading { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.5rem; border-radius: .5rem; background: #193b50; color: #fff; }
    .transport-heading h1 { margin: 0; color: #fff; font-size: 1.6rem; font-weight: 700; }
    .transport-heading p { margin: .35rem 0 0; color: #c9e3e1; font-size: .9rem; }
    .transport-heading .btn { flex-shrink: 0; background: #fff; border-color: #fff; color: #193b50; font-weight: 700; }
    .transport-table-panel { min-width: 0; margin-top: 1rem; padding: 1.35rem; border: 1px solid #e1e9ed; border-radius: .5rem; background: #fff; }
    .transport-table-title { margin: 0 0 1rem; color: #233447; font-size: 1.1rem; font-weight: 700; }
    .transport-workspace .datatable-header h1 { display: none; }
    .transport-workspace .datatable-header { min-height: 1.5rem; color: #667886; font-size: .8rem; }
    .transport-workspace .datatable-header p { margin-left: 0 !important; }
    .transport-workspace .datatable-search-input { border: 1px solid #dbe5e8; border-radius: .4rem; background: #f7faf9; }
    .transport-workspace .crud-table { overflow: hidden; border: 1px solid #e5ecee !important; border-radius: .4rem !important; box-shadow: none !important; }
    .transport-workspace .crud-table thead th { padding: .9rem .75rem; border-bottom: 1px solid #dce8e7; background: #eef5f3; color: #526b70; font-size: .7rem; font-weight: 700; text-transform: uppercase; }
    .transport-workspace .crud-table tbody td { padding: .85rem .75rem; border-color: #edf1f2; background: #fff; color: #354b59; font-size: .85rem; vertical-align: middle; }
    .transport-workspace .crud-table tbody tr:hover td { background: #f5faf8; }
    .transport-workspace .crud-table tfoot { display: none; }
    .transport-workspace .crud-table .btn { margin: .1rem; }
    .transport-workspace .dataTables_wrapper { overflow-x: auto; }
    @media (max-width: 760px) {
        .transport-heading, .transport-table-panel { padding: 1rem; }
        .transport-heading h1 { font-size: 1.35rem; }
    }
</style>
@endpush

@section('content')
<div class="transport-workspace" bp-section="crud-operation-list">
    <header class="transport-heading">
        <div>
            <h1>{{ ucfirst($crud->entity_name_plural) }}</h1>
            <p>{{ $crud->entity_name === 'stop' ? 'Manage locations across your transport network.' : 'Manage routes and their ordered stops.' }}</p>
        </div>
        @if ($crud->hasAccess('create'))
            <a href="{{ url($crud->route.'/create') }}" class="btn">
                <i class="la la-plus" aria-hidden="true"></i> Add {{ $crud->entity_name }}
            </a>
        @endif
    </header>

    <section class="transport-table-panel" aria-labelledby="transport-table-heading">
        <h2 class="transport-table-title" id="transport-table-heading">{{ ucfirst($crud->entity_name_plural) }} list</h2>
        <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" />
    </section>
</div>
@endsection
