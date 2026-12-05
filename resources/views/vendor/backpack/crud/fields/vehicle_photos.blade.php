@php
    $field['wrapper'] = $field['wrapper'] ?? [];
    $field['wrapper']['data-init-function'] = 'bpFieldInitVehiclePhotos';
    $field['wrapper']['data-field-name'] = $field['name'];

    $photos = old($field['name']) ?? $field['value'] ?? [];
    if (is_string($photos)) {
        $photos = json_decode($photos, true) ?: [];
    }
    $disk = $field['disk'] ?? 'public';
    $prefix = $field['prefix'] ?? '';
@endphp

@include('crud::fields.inc.wrapper_start')
    <label>{!! $field['label'] !!}</label>

    <div class="vehicle-photos-grid mb-2">
        @foreach ($photos as $path)
            @continue(! is_string($path) || $path === '')
            @php
                // MultipleFiles stores the full relative path; only add the prefix if it's missing
                $relativePath = $prefix && ! str_starts_with($path, $prefix) ? $prefix.$path : $path;
            @endphp
            <div class="vehicle-photo-item" data-filename="{{ $path }}">
                <img src="{{ url('storage/'.$relativePath) }}" alt="Vehicle photo" decoding="async">
                <button type="button" class="btn btn-sm btn-danger vehicle-photo-remove" title="Remove photo" aria-label="Remove photo"><i class="la la-trash"></i></button>
            </div>
        @endforeach
    </div>

    <input name="{{ $field['name'] }}[]" type="hidden" value="">
    <input
        type="file"
        name="{{ $field['name'] }}[]"
        multiple
        @include('crud::fields.inc.attributes', ['default_class' => 'form-control vehicle-photos-input'])
    >

    {{-- HINT --}}
    @if (isset($field['hint']))
        <p class="help-block">{!! $field['hint'] !!}</p>
    @endif
@include('crud::fields.inc.wrapper_end')

@push('crud_fields_styles')
    <style>
        .vehicle-photos-grid { display: flex; flex-wrap: wrap; gap: 10px; }
        .vehicle-photos-grid:empty { display: none; }
        .vehicle-photo-item { position: relative; width: 120px; height: 90px; border: 1px solid #d9d9d9; border-radius: 6px; overflow: hidden; }
        .vehicle-photo-item img { width: 100%; height: 100%; object-fit: cover; }
        .vehicle-photo-item .vehicle-photo-remove { position: absolute; top: 4px; right: 4px; padding: 0 5px; line-height: 1.4; }
        .vehicle-photo-item.vehicle-photo-new::after { content: 'New'; position: absolute; left: 4px; bottom: 4px; background: rgba(32, 107, 196, .85); color: #fff; font-size: .7rem; padding: 1px 6px; border-radius: 4px; }
    </style>
@endpush

@push('crud_fields_scripts')
    <script>
        function bpFieldInitVehiclePhotos(element) {
            const fieldName = element.attr('data-field-name');
            const input = element.find('.vehicle-photos-input')[0];
            const grid = element.find('.vehicle-photos-grid');
            let selected = new DataTransfer();

            // removing an already stored photo: flag it for the MultipleFiles uploader
            grid.on('click', '.vehicle-photo-item[data-filename] .vehicle-photo-remove', function () {
                const item = $(this).closest('.vehicle-photo-item');
                $('<input type="hidden">').attr('name', 'clear_' + fieldName + '[]')
                    .val(item.attr('data-filename')).insertAfter(input);
                item.remove();
            });

            input.addEventListener('change', function () {
                Array.from(input.files).forEach(function (file) {
                    const key = file.name + ':' + file.size;
                    const exists = Array.from(selected.files)
                        .some(f => f.name + ':' + f.size === key);
                    if (exists) return;

                    selected.items.add(file);
                    const item = $('<div class="vehicle-photo-item vehicle-photo-new"></div>').data('file-key', key);
                    item.append($('<img alt="New photo">').attr('src', URL.createObjectURL(file)));
                    item.append('<button type="button" class="btn btn-sm btn-danger vehicle-photo-remove" title="Remove photo" aria-label="Remove photo"><i class="la la-trash"></i></button>');
                    grid.append(item);
                });
                input.files = selected.files;
            });

            // removing a newly picked (not yet uploaded) photo
            grid.on('click', '.vehicle-photo-new .vehicle-photo-remove', function () {
                const item = $(this).closest('.vehicle-photo-item');
                const key = item.data('file-key');
                const remaining = new DataTransfer();
                Array.from(selected.files).forEach(function (file) {
                    if (file.name + ':' + file.size !== key) remaining.items.add(file);
                });
                selected = remaining;
                input.files = selected.files;
                URL.revokeObjectURL(item.find('img').attr('src'));
                item.remove();
            });
        }
    </script>
@endpush
