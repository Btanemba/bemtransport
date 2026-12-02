@php
    $auditFields = [
        'Created by' => $card?->creator?->name,
        'Created at' => $card?->created_at?->toDateTimeString(),
        'Updated by' => $card?->updater?->name,
        'Updated at' => $card?->updated_at?->toDateTimeString(),
    ];
@endphp

@foreach ($auditFields as $label => $value)
    <div class="form-group col-md-3 mb-3">
        <label for="rfid-audit-{{ \Illuminate\Support\Str::slug($label) }}">{{ $label }}</label>
        <input id="rfid-audit-{{ \Illuminate\Support\Str::slug($label) }}" type="text" class="form-control" value="{{ $value ?? '' }}" style="background-color: #e9ecef;" readonly>
    </div>
@endforeach
