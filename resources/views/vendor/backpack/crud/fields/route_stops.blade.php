@php
    $field['wrapper'] = $field['wrapper'] ?? [];
    $field['wrapper']['data-init-function'] = 'bpFieldInitRouteStops';
    $selectedStops = old('stop_ids', isset($entry) ? $entry->routeStops->pluck('stop_id')->all() : []);
    $selectedStops = is_array($selectedStops) ? array_values($selectedStops) : [];
    $stopNames = old('stop_names', []);
    $stopNames = is_array($stopNames) ? array_values($stopNames) : [];
    $travelMinutes = old('travel_minutes', isset($entry) ? $entry->routeStops->pluck('travel_minutes')->all() : []);
    $travelMinutes = is_array($travelMinutes) ? array_values($travelMinutes) : [];
    if (count($selectedStops) < 2) {
        $selectedStops = array_pad($selectedStops, 2, '');
    }
@endphp

@include('crud::fields.inc.wrapper_start')
    <label>{{ $field['label'] }}</label>
    <p class="text-muted small">Travel time is how many minutes the bus takes from the previous stop, so passengers can see the departure time at every stop.</p>
    <div data-route-stop-list>
        @foreach ($selectedStops as $selectedStop)
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2" data-route-stop-row>
                <span class="text-muted" data-route-stop-position></span>
                <div class="flex-grow-1" style="min-width: 12rem">
                    <select name="stop_ids[]" class="form-control form-select" aria-label="Stop {{ $loop->iteration }}" required>
                        <option value="">Select a stop</option>
                        @foreach ($field['stops'] as $stop)
                            <option value="{{ $stop->id }}" @selected((string) $selectedStop === (string) $stop->id)>{{ $stop->name }}{{ $stop->location ? ' - ' . $stop->location : '' }}</option>
                        @endforeach
                        <option value="new" @selected($selectedStop === 'new')>Create new stop</option>
                    </select>
                    <input type="text" name="stop_names[]" class="form-control mt-2 {{ $selectedStop === 'new' ? '' : 'd-none' }}" value="{{ $stopNames[$loop->index] ?? '' }}" placeholder="Stop name" aria-label="New stop name" maxlength="255" data-new-stop-name @if($selectedStop === 'new') required @endif>
                    @error('stop_ids.' . $loop->index)<div class="text-danger">{{ $message }}</div>@enderror
                    @error('stop_names.' . $loop->index)<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div data-travel-minutes-wrap style="width: 10rem">
                    <div class="input-group">
                        <input type="number" name="travel_minutes[]" class="form-control" value="{{ $travelMinutes[$loop->index] ?? '' }}" min="0" max="1440" step="1" placeholder="Travel time" aria-label="Minutes from previous stop" data-travel-minutes>
                        <span class="input-group-text">min</span>
                    </div>
                    @error('travel_minutes.' . $loop->index)<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <button type="button" class="btn btn-outline-secondary" data-move-up title="Move stop up" aria-label="Move stop up"><i class="la la-arrow-up" aria-hidden="true"></i></button>
                <button type="button" class="btn btn-outline-secondary" data-move-down title="Move stop down" aria-label="Move stop down"><i class="la la-arrow-down" aria-hidden="true"></i></button>
                <button type="button" class="btn btn-outline-danger" data-remove-stop title="Remove stop" aria-label="Remove stop"><i class="la la-trash" aria-hidden="true"></i></button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-outline-primary" data-add-stop><i class="la la-plus" aria-hidden="true"></i> Add stop</button>
    <template data-route-stop-template>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2" data-route-stop-row>
            <span class="text-muted" data-route-stop-position></span>
            <div class="flex-grow-1" style="min-width: 12rem">
                <select name="stop_ids[]" class="form-control form-select" required>
                    <option value="">Select a stop</option>
                    @foreach ($field['stops'] as $stop)
                        <option value="{{ $stop->id }}">{{ $stop->name }}{{ $stop->location ? ' - ' . $stop->location : '' }}</option>
                    @endforeach
                    <option value="new">Create new stop</option>
                </select>
                <input type="text" name="stop_names[]" class="form-control mt-2 d-none" placeholder="Stop name" aria-label="New stop name" maxlength="255" data-new-stop-name>
            </div>
            <div data-travel-minutes-wrap style="width: 10rem">
                <div class="input-group">
                    <input type="number" name="travel_minutes[]" class="form-control" min="0" max="1440" step="1" placeholder="Travel time" aria-label="Minutes from previous stop" data-travel-minutes>
                    <span class="input-group-text">min</span>
                </div>
            </div>
            <button type="button" class="btn btn-outline-secondary" data-move-up title="Move stop up" aria-label="Move stop up"><i class="la la-arrow-up" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-outline-secondary" data-move-down title="Move stop down" aria-label="Move stop down"><i class="la la-arrow-down" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-outline-danger" data-remove-stop title="Remove stop" aria-label="Remove stop"><i class="la la-trash" aria-hidden="true"></i></button>
        </div>
    </template>
@include('crud::fields.inc.wrapper_end')

@push('crud_fields_scripts')
<script>
    function bpFieldInitRouteStops(element) {
        const wrapper = element[0];
        const list = wrapper.querySelector('[data-route-stop-list]');
        const template = wrapper.querySelector('[data-route-stop-template]');

        function refreshRows() {
            const rows = Array.from(list.querySelectorAll('[data-route-stop-row]'));
            const selectedStops = new Set(rows.map(row => row.querySelector('select').value).filter(value => value && value !== 'new'));
            rows.forEach((row, index) => {
                const label = index === 0 ? 'Start' : (index === rows.length - 1 ? 'Destination' : 'Stop ' + index);
                row.querySelector('[data-route-stop-position]').textContent = label;
                row.querySelector('[data-route-stop-position]').style.minWidth = '6rem';
                const select = row.querySelector('select');
                const name = row.querySelector('[data-new-stop-name]');
                Array.from(select.options).forEach(option => {
                    const usedElsewhere = option.value && option.value !== 'new' && option.value !== select.value && selectedStops.has(option.value);
                    option.hidden = Boolean(usedElsewhere);
                    option.disabled = Boolean(usedElsewhere);
                });
                select.setAttribute('aria-label', label);
                name.setAttribute('aria-label', label + ' name');
                name.classList.toggle('d-none', select.value !== 'new');
                name.required = select.value === 'new';
                const travelWrap = row.querySelector('[data-travel-minutes-wrap]');
                const travelInput = travelWrap.querySelector('[data-travel-minutes]');
                travelWrap.classList.toggle('d-none', index === 0);
                if (index === 0) travelInput.value = '';
                travelInput.setAttribute('aria-label', 'Minutes from previous stop to ' + label);
                row.querySelector('[data-move-up]').disabled = index === 0;
                row.querySelector('[data-move-down]').disabled = index === rows.length - 1;
                row.querySelector('[data-remove-stop]').disabled = rows.length <= 2;
            });
        }

        wrapper.addEventListener('change', function (event) {
            if (event.target.matches('[data-route-stop-row] select')) refreshRows();
        });

        wrapper.addEventListener('click', function (event) {
            const button = event.target.closest('button');
            if (!button) return;
            if (button.hasAttribute('data-add-stop')) {
                const newRow = template.content.firstElementChild.cloneNode(true);
                list.insertBefore(newRow, list.lastElementChild);
                refreshRows();
                newRow.querySelector('select').focus();
                return;
            }
            const row = button.closest('[data-route-stop-row]');
            if (!row) return;
            if (button.hasAttribute('data-move-up') && row.previousElementSibling) {
                list.insertBefore(row, row.previousElementSibling);
            } else if (button.hasAttribute('data-move-down') && row.nextElementSibling) {
                list.insertBefore(row.nextElementSibling, row);
            } else if (button.hasAttribute('data-remove-stop')) {
                row.remove();
            }
            refreshRows();
        });

        refreshRows();
    }
</script>
@endpush
