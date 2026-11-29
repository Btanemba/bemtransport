@php
    if (isset($field['value']) && $field['value'] instanceof \Carbon\CarbonInterface) {
        $field['value'] = $field['value']->toDateString();
    }
@endphp

@include('crud::fields.inc.wrapper_start')
    <label>{!! $field['label'] !!}</label>
    @include('crud::fields.inc.translatable_icon')
    <input
        type="date"
        name="{{ $field['name'] }}"
        value="{{ old_empty_or_null($field['name'], '') ?? $field['value'] ?? $field['default'] ?? '' }}"
        data-init-function="bpFieldInitLongDateElement"
        bp-field-main-input
        @include('crud::fields.inc.attributes')
    >
@include('crud::fields.inc.wrapper_end')

@push('crud_fields_styles')
    @basset('https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css')
@endpush

@push('crud_fields_scripts')
    @basset('https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js')
    <script>
        function bpFieldInitLongDateElement(element) {
            if (typeof flatpickr === 'undefined') return;

            flatpickr(element[0], {
                altInput: true,
                altFormat: 'd - F - Y',
                dateFormat: 'Y-m-d',
                disableMobile: true
            });
        }
    </script>
@endpush
