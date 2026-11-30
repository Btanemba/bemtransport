@php
    $field['wrapper'] = $field['wrapper'] ?? [];
    $field['wrapper']['data-init-function'] = 'bpFieldInitPersonPhoto';
    $photoUrl = !empty($field['value'])
        ? \Storage::disk($field['disk'])->temporaryUrl(($field['prefix'] ?? '').$field['value'], now()->addMinutes($field['expiration']))
        : '';
@endphp

@include('crud::fields.inc.wrapper_start')
    <div class="row g-3">
        <div class="col-sm-6">
            <label for="person-profile-photo">{{ $field['label'] }}</label>
            <div class="text-muted small mb-1">Maximum file size: 5 MB</div>
            <input id="person-profile-photo" type="file" name="{{ $field['name'] }}" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control person-photo-input" aria-disabled="{{ $photoUrl ? 'true' : 'false' }}" {{ $photoUrl ? 'tabindex=-1' : '' }}>
            <input type="hidden" name="{{ $field['name'] }}" value="" class="person-photo-clear" disabled>
        </div>
        <div class="col-sm-6">
            <label>Current photo</label>
            <div class="person-photo-preview">
                <img src="{{ $photoUrl }}" alt="Current photo" class="person-photo-image {{ $photoUrl ? '' : 'd-none' }}">
                <span class="person-photo-empty {{ $photoUrl ? 'd-none' : '' }}">Empty</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger mt-2 person-photo-remove {{ $photoUrl ? '' : 'd-none' }}" title="Remove photo" aria-label="Remove photo"><i class="la la-trash"></i></button>
        </div>
    </div>
@include('crud::fields.inc.wrapper_end')

@push('crud_fields_styles')
    <style>
        .person-photo-preview { width: 200px; max-width: 100%; aspect-ratio: 1; border: 1px solid #d9d9d9; border-radius: 6px; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #667085; }
        .person-photo-preview img { width: 100%; height: 100%; object-fit: cover; }
        .person-photo-input[aria-disabled="true"] { pointer-events: none; background-color: #e9ecef; }
    </style>
@endpush

@push('crud_fields_scripts')
    <script>
        function bpFieldInitPersonPhoto(element) {
            const input = element.find('.person-photo-input')[0];
            const clear = element.find('.person-photo-clear')[0];
            const image = element.find('.person-photo-image');
            const empty = element.find('.person-photo-empty');
            const remove = element.find('.person-photo-remove');
            const savedUrl = image.attr('src');
            let previewUrl = null;

            function showPhoto(url) {
                image.attr('src', url || '').toggleClass('d-none', !url);
                empty.toggleClass('d-none', !!url);
                remove.toggleClass('d-none', !url);
                input.setAttribute('aria-disabled', url ? 'true' : 'false');
                input.tabIndex = url ? -1 : 0;
            }

            input.addEventListener('click', function (event) {
                if (input.getAttribute('aria-disabled') === 'true') event.preventDefault();
            });

            input.addEventListener('keydown', function (event) {
                if (input.getAttribute('aria-disabled') === 'true' && (event.key === 'Enter' || event.key === ' ')) event.preventDefault();
            });

            input.addEventListener('change', function () {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = input.files.length ? URL.createObjectURL(input.files[0]) : null;
                if (previewUrl) clear.disabled = true;
                showPhoto(previewUrl || (clear.disabled ? savedUrl : ''));
            });

            remove.on('click', function () {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = null;
                input.value = '';
                clear.disabled = false;
                showPhoto('');
            });
        }
    </script>
@endpush
