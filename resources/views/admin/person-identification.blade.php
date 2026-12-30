<fieldset class="mb-3">
    <legend class="fs-4 fw-semibold mb-2">Identification <span class="text-danger">*</span></legend>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="identification_type" id="identification-national-id" value="national_id" {{ $identificationType === 'national_id' ? 'checked' : '' }}>
        <label class="form-check-label" for="identification-national-id">National ID</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="identification_type" id="identification-passport" value="passport_number" {{ $identificationType === 'passport_number' ? 'checked' : '' }}>
        <label class="form-check-label" for="identification-passport">Passport</label>
    </div>
</fieldset>

<script>
    function updateIdentificationFields(form) {
        const selected = form.querySelector('input[name="identification_type"]:checked');
        ['national_id', 'passport_number'].forEach(function (name) {
            const field = form.querySelector('[bp-field-name="' + name + '"]');
            if (!field) return;

            const required = selected && name === selected.value;
            field.style.display = required ? '' : 'none';
            field.querySelector('input[name="' + name + '"]').required = Boolean(required);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const identification = document.querySelector('input[name="identification_type"]');
        if (identification) updateIdentificationFields(identification.form);
    });

    document.addEventListener('change', function (event) {
        if (event.target.name === 'identification_type') updateIdentificationFields(event.target.form);
    });
</script>
