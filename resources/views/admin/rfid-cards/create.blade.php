@extends(backpack_view('blank'))

@php
    $breadcrumbs = $breadcrumbs ?? [
        trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
        $crud->entity_name_plural => url($crud->route),
        trans('backpack::crud.add') => false,
    ];
@endphp

@section('header')
    <section class="container-fluid rfid-create-header d-print-none" bp-section="page-header">
        <div>
            <div class="rfid-create-eyebrow">Bus Cards</div>
            <h1 bp-section="page-heading">Register Bus Card</h1>
        </div>
        @if ($crud->hasAccess('list'))
            <a class="rfid-create-back" href="{{ $crud->getOperationSetting('backToAllEntriesUrl') ?? url($crud->route) }}">
                <i class="la la-arrow-left" aria-hidden="true"></i> All Bus Cards
            </a>
        @endif
    </section>
@endsection

@section('content')
    <div class="rfid-create" bp-section="crud-operation-create">
        @include('crud::inc.grouped_errors', ['id' => $id ?? 'crudForm'])

        <form method="post" action="{{ url($crud->route) }}" id="{{ $id ?? 'crudForm' }}"
            @if ($crud->hasUploadFields('create')) enctype="multipart/form-data" @endif>
            {!! csrf_field() !!}
            @include('crud::form_content', ['fields' => $crud->fields(), 'action' => 'create', 'id' => $id ?? 'crudForm'])
            <div class="d-none" id="parentLoadedAssets">{{ json_encode(\Backpack\Basset\Facades\Basset::loaded()) }}</div>
            @include('crud::inc.form_save_buttons')
        </form>
    </div>
@endsection

@push('after_styles')
<style>
    .rfid-create-header {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 1rem;
        margin: 0 0 1.5rem;
    }
    .rfid-create-header h1 { margin: .25rem 0 0; font-size: 1.8rem; font-weight: 700; }
    .rfid-create-eyebrow { color: #14796c; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    .rfid-create-back { color: #475569; font-size: .875rem; font-weight: 600; white-space: nowrap; }
    .rfid-create { width: 100%; }
    .rfid-create form > .card {
        border: 1px solid #dce5e3;
        border-top: 3px solid #168777;
        border-radius: 6px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(32, 54, 51, .06);
    }
    .rfid-create form > .card > .card-body { padding: 1.75rem; }
    .rfid-create h3 { color: #183c38; font-size: 1.125rem; font-weight: 700; }
    .rfid-create [bp-section="crud-field"] > label { color: #344a48; font-size: 1rem; font-weight: 600; margin-bottom: .5rem; }
    .rfid-create .form-control, .rfid-create .form-select { min-height: 46px; border-radius: 4px; font-size: 1rem; }
    .rfid-create .input-group-text { color: #55716c; background: #f3f8f6; border-color: #dce5e3; }
    .rfid-create .saveActions { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.25rem !important; }
    @media (max-width: 575px) {
        .rfid-create-header { align-items: start; flex-direction: column; }
        .rfid-create-header h1 { font-size: 1.5rem; }
        .rfid-create form > .card > .card-body { padding: 1.15rem; }
    }
</style>
@endpush
