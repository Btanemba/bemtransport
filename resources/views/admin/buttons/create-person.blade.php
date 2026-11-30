@if ($crud->hasAccess('create'))
    <div class="dropdown d-inline-block">
        <button type="button" class="btn btn-primary dropdown-toggle" bp-button="create" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="la la-plus"></i> <span>{{ trans('backpack::crud.add') }} {{ $crud->entity_name }}</span>
        </button>
        <div class="dropdown-menu">
            @forelse (\App\Models\BemRole::orderBy('name')->get() as $role)
                <a class="dropdown-item" href="{{ url($crud->route.'/create') }}?bem_role_id={{ $role->id }}">{{ $role->name }}</a>
            @empty
                <span class="dropdown-item text-muted">No roles available</span>
            @endforelse
        </div>
    </div>
@endif
