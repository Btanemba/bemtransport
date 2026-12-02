@php
    $field['wrapper'] = $field['wrapper'] ?? [];
    $field['wrapper']['data-init-function'] = 'bpFieldInitRfidPerson';
    $currentValue = old_empty_or_null($field['name'], '') ?? $field['value'] ?? $field['default'] ?? '';
    $people = call_user_func($field['options'], $field['model']::query());
    $photoDisk = \Storage::disk('local');
@endphp

@include('crud::fields.inc.wrapper_start')
    <label for="rfid-person-select">{{ $field['label'] }}</label>
    <select id="rfid-person-select" name="{{ $field['name'] }}" class="form-control form-select">
        <option value="">-</option>
        @foreach ($people as $person)
            <option value="{{ $person->getKey() }}"
                data-name="{{ $person->{$field['attribute']} }}"
                data-photo="{{ $person->profile_photo && $photoDisk instanceof \Illuminate\Filesystem\FilesystemAdapter ? $photoDisk->temporaryUrl($person->profile_photo, now()->addHour()) : '' }}"
                @selected((string) $currentValue === (string) $person->getKey())>{{ $person->{$field['attribute']} }}</option>
        @endforeach
    </select>
@include('crud::fields.inc.wrapper_end')

@push('crud_fields_styles')
<style>
    .rfid-person-menu { position: absolute; z-index: 2000; max-height: 260px; overflow-y: auto; margin: 4px 0 0; padding: 4px; list-style: none; background: #fff; border: 1px solid #d5e0dd; border-radius: 4px; box-shadow: 0 8px 20px rgba(32, 54, 51, .12); }
    .rfid-person-menu .ui-menu-item-wrapper { display: flex; align-items: center; gap: .75rem; padding: .55rem .7rem; border-radius: 4px; cursor: pointer; }
    .rfid-person-menu .ui-state-active { background: #e8f4f1; }
    .rfid-person-avatar { display: flex; flex: 0 0 40px; width: 40px; height: 40px; align-items: center; justify-content: center; overflow: hidden; border-radius: 50%; background: #e8f1ef; color: #4a726a; }
    .rfid-person-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .rfid-person-name { color: #183c38; font-weight: 600; }
    .ui-helper-hidden-accessible { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
</style>
@endpush

@push('crud_fields_scripts')
@basset('https://cdn.jsdelivr.net/npm/jquery-ui@1.13.2/dist/jquery-ui.min.js')
<script>
    function bpFieldInitRfidPerson(element) {
        const person = element.find('select[name="person_id"]')[0];
        if (!person || !jQuery.fn.autocomplete) return;

        const people = Array.from(person.options).filter(option => option.value).map(option => ({
            label: option.textContent.trim(),
            name: option.dataset.name,
            value: option.value,
            photo: option.dataset.photo,
        }));
        const search = document.createElement('input');
        search.type = 'search';
        search.id = 'rfid-person-search';
        search.className = 'form-control rfid-person-search';
        search.placeholder = 'Search people';
        search.setAttribute('aria-label', 'Person');
        search.value = person.selectedOptions[0]?.value ? person.selectedOptions[0].textContent.trim() : '';
        search.required = person.required;
        person.required = false;
        person.before(search);
        person.style.display = 'none';
        element.find('label[for="rfid-person-select"]').attr('for', search.id);
        const feedback = document.createElement('div');
        feedback.className = 'form-text';
        feedback.setAttribute('role', 'status');
        search.after(feedback);

        const autocomplete = jQuery(search).autocomplete({
            source: function (request, respond) {
                const term = request.term.trim();
                respond(term ? jQuery.ui.autocomplete.filter(people, term) : []);
            },
            minLength: 1,
            classes: { 'ui-autocomplete': 'rfid-person-menu' },
            response: function (event, result) {
                feedback.textContent = search.value.trim() && !result.content.length ? 'No matching people' : '';
            },
            focus: function (event) { event.preventDefault(); },
            select: function (event, result) {
                event.preventDefault();
                person.value = result.item.value;
                search.value = result.item.label;
                search.setCustomValidity('');
                feedback.textContent = '';
                person.dispatchEvent(new Event('change', { bubbles: true }));
            },
        }).on('input', function () {
            person.value = '';
            if (!this.value.trim()) feedback.textContent = '';
            this.setCustomValidity(this.value.trim() ? 'Select a person from the list.' : '');
            person.dispatchEvent(new Event('change', { bubbles: true }));
        }).autocomplete('instance');

        autocomplete._renderItem = function (list, item) {
            const avatar = jQuery('<span>').addClass('rfid-person-avatar');
            if (item.photo) {
                const image = jQuery('<img>').attr({ src: item.photo, alt: '', loading: 'lazy' });
                image.on('error', function () { avatar.empty().append(jQuery('<i>').addClass('la la-user')); });
                avatar.append(image);
            } else {
                avatar.append(jQuery('<i>').addClass('la la-user'));
            }
            const details = jQuery('<span>');
            details.append(jQuery('<div>').addClass('rfid-person-name').text(item.name));
            return jQuery('<li>').append(jQuery('<div>').append(avatar, details)).appendTo(list);
        };
    }
</script>
@endpush
