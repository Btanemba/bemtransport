@php
    $value = old_empty_or_null($field['name'], '') ?? $field['value'] ?? $field['default'] ?? '';
@endphp
@include('crud::fields.inc.wrapper_start')
    <label>{{ $field['label'] }}</label>
    <select class="form-control form-select" style="background-color: #e9ecef" disabled>
        <option value="">-</option>
        @foreach ($field['options'] as $key => $label)
            <option value="{{ $key }}" @if ($key == $value) selected @endif>{{ $label }}</option>
        @endforeach
    </select>
    <input type="hidden" name="{{ $field['name'] }}" value="{{ $value }}">
@include('crud::fields.inc.wrapper_end')
