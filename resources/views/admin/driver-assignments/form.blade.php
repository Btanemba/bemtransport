@extends(backpack_view('blank'))

@php
    $editing = $crud->getCurrentOperation() === 'update';
    $breadcrumbs = $breadcrumbs ?? [
        trans('backpack::crud.admin') => backpack_url('dashboard'),
        $crud->entity_name_plural => url($crud->route),
        $editing ? trans('backpack::crud.edit') : trans('backpack::crud.add') => false,
    ];
@endphp

@section('header')
    <section class="container-fluid assignment-form-header d-print-none" bp-section="page-header">
        <div>
            <div class="assignment-form-eyebrow">Driver Assignments</div>
            <h1 bp-section="page-heading">{{ $editing ? 'Edit assignment' : 'New assignment' }}</h1>
        </div>
        @if ($crud->hasAccess('list'))
            <a class="assignment-form-back" href="{{ $crud->getOperationSetting('backToAllEntriesUrl') ?? url($crud->route) }}">
                <i class="la la-arrow-left" aria-hidden="true"></i> All assignments
            </a>
        @endif
    </section>
@endsection

@section('content')
    <div class="assignment-form" bp-section="crud-operation-{{ $editing ? 'update' : 'create' }}">
        @include('crud::inc.grouped_errors', ['id' => $id ?? 'crudForm'])

        <form method="post" action="{{ $editing ? url($crud->route.'/'.$entry->getKey()) : url($crud->route) }}" id="{{ $id ?? 'crudForm' }}"
            @if ($crud->hasUploadFields($editing ? 'update' : 'create', $editing ? $entry->getKey() : null)) enctype="multipart/form-data" @endif>
            {!! csrf_field() !!}
            @if ($editing)
                {!! method_field('PUT') !!}
                @includeWhen($crud->model->translationEnabled(), 'crud::inc.edit_translation_notice')
            @endif
            @if (view()->exists('vendor.backpack.crud.form_content'))
                @include('vendor.backpack.crud.form_content', ['fields' => $crud->fields(), 'action' => $editing ? 'edit' : 'create', 'id' => $id ?? 'crudForm'])
            @else
                @include('crud::form_content', ['fields' => $crud->fields(), 'action' => $editing ? 'edit' : 'create', 'id' => $id ?? 'crudForm'])
            @endif
            <div class="d-none" id="parentLoadedAssets">{{ json_encode(\Backpack\Basset\Facades\Basset::loaded()) }}</div>
            @include('crud::inc.form_save_buttons')
        </form>
    </div>
@endsection

@push('after_styles')
<style>
    .assignment-form-header { display: flex; justify-content: space-between; align-items: end; flex-wrap: wrap; gap: 1rem; margin: 0 0 1.5rem; }
    .assignment-form-header h1 { margin: .25rem 0 0; color: #233447; font-size: 1.8rem; font-weight: 700; }
    .assignment-form-eyebrow { color: #14796c; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
    .assignment-form-back { color: #475569; font-size: .875rem; font-weight: 600; }
    .assignment-form { width: 100%; }
    .assignment-form form > .card { border: 1px solid #dce5e3; border-top: 3px solid #168777; border-radius: 6px; background: #fff; box-shadow: 0 8px 24px rgba(32, 54, 51, .06); }
    .assignment-form form > .card > .card-body { padding: 1.75rem; }
    .assignment-form h2 { margin: 0 0 1.2rem; color: #193b50; font-size: 1.1rem; font-weight: 700; }
    .assignment-form .assignment-period-heading { margin-top: .75rem; padding-top: 1.5rem; border-top: 1px solid #e6eeeb; }
    .assignment-form [bp-section="crud-field"] > label { margin-bottom: .5rem; color: #344a48; font-size: .9rem; font-weight: 600; }
    .assignment-form .form-control, .assignment-form .form-select { min-height: 46px; border-radius: 4px; font-size: .95rem; }
    .assignment-form .saveActions { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.25rem !important; }
    @media (max-width: 575px) {
        .assignment-form-header { align-items: start; flex-direction: column; }
        .assignment-form-header h1 { font-size: 1.5rem; }
        .assignment-form form > .card > .card-body { padding: 1.15rem; }
    }
</style>
@endpush
