@php
    $field['wrapper'] = $field['wrapper'] ?? [];
    $field['wrapper']['data-init-function'] = 'bpFieldInitRouteSchedule';
    $periodLabels = ['mon_sat' => 'Monday–Saturday', 'sunday' => 'Sunday'];
@endphp

@include('crud::fields.inc.wrapper_start')
    <label>{{ $field['label'] }}</label>
    <p class="text-muted small">Departure times from the start of the route.</p>
    @foreach ($periodLabels as $dayGroup => $periodLabel)
        @php
            $departures = isset($entry) ? $entry->departures->where('day_group', $dayGroup) : collect();
            $defaultStatus = $departures->isEmpty() ? 'not_set' : ($departures->first()->departure_time === null ? 'no_service' : 'departures');
            $status = old('schedule.' . $dayGroup . '.status', $defaultStatus);
            $times = old('schedule.' . $dayGroup . '.times', $departures->whereNotNull('departure_time')->map(fn ($departure) => substr($departure->departure_time, 0, 5))->values()->all());
            $times = is_array($times) && count($times) ? $times : [''];
        @endphp
        <fieldset class="mb-3" data-schedule-period>
            <legend class="fs-6">{{ $periodLabel }}</legend>
            <select name="schedule[{{ $dayGroup }}][status]" class="form-control form-select" aria-label="{{ $periodLabel }} service" data-schedule-status>
                <option value="not_set" @selected($status === 'not_set')>Schedule not set</option>
                <option value="departures" @selected($status === 'departures')>Departure times</option>
                <option value="no_service" @selected($status === 'no_service')>No service</option>
            </select>
            @error('schedule.' . $dayGroup . '.status')<div class="text-danger">{{ $message }}</div>@enderror
            <div class="mt-2 {{ $status === 'departures' ? '' : 'd-none' }}" data-schedule-times>
                <div data-schedule-list>
                    @foreach ($times as $time)
                        <div class="d-flex align-items-center gap-2 mb-2" data-schedule-row>
                            <input type="time" name="schedule[{{ $dayGroup }}][times][]" value="{{ $time }}" class="form-control" aria-label="{{ $periodLabel }} departure time" @if($status !== 'departures') disabled @else required @endif>
                            <button type="button" class="btn btn-outline-danger" data-remove-departure title="Remove departure" aria-label="Remove departure"><i class="la la-trash" aria-hidden="true"></i></button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-outline-primary" data-add-departure><i class="la la-plus" aria-hidden="true"></i> Add departure</button>
                @error('schedule.' . $dayGroup . '.times')<div class="text-danger">{{ $message }}</div>@enderror
                @foreach ($errors->get('schedule.' . $dayGroup . '.times.*') as $messages)
                    @foreach ($messages as $message)<div class="text-danger">{{ $message }}</div>@endforeach
                @endforeach
            </div>
            <template data-schedule-template>
                <div class="d-flex align-items-center gap-2 mb-2" data-schedule-row>
                    <input type="time" name="schedule[{{ $dayGroup }}][times][]" class="form-control" aria-label="{{ $periodLabel }} departure time" required>
                    <button type="button" class="btn btn-outline-danger" data-remove-departure title="Remove departure" aria-label="Remove departure"><i class="la la-trash" aria-hidden="true"></i></button>
                </div>
            </template>
        </fieldset>
    @endforeach
@include('crud::fields.inc.wrapper_end')

@push('crud_fields_scripts')
<script>
    function bpFieldInitRouteSchedule(element) {
        const wrapper = element[0];
        function refresh(period) {
            const enabled = period.querySelector('[data-schedule-status]').value === 'departures';
            period.querySelector('[data-schedule-times]').classList.toggle('d-none', !enabled);
            period.querySelectorAll('[data-schedule-row] input').forEach(input => {
                input.disabled = !enabled;
                input.required = enabled;
            });
        }
        wrapper.addEventListener('change', event => {
            if (event.target.matches('[data-schedule-status]')) refresh(event.target.closest('[data-schedule-period]'));
        });
        wrapper.addEventListener('click', event => {
            const button = event.target.closest('button');
            if (!button) return;
            const period = button.closest('[data-schedule-period]');
            if (button.hasAttribute('data-add-departure')) {
                const row = period.querySelector('[data-schedule-template]').content.firstElementChild.cloneNode(true);
                period.querySelector('[data-schedule-list]').appendChild(row);
                refresh(period);
                row.querySelector('input').focus();
            } else if (button.hasAttribute('data-remove-departure')) {
                button.closest('[data-schedule-row]').remove();
            }
        });
        wrapper.querySelectorAll('[data-schedule-period]').forEach(refresh);
    }
</script>
@endpush
