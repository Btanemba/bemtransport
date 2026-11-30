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
    document.addEventListener('change', function (event) {
        if (event.target.name !== 'identification_type') return;

        const form = event.target.form;
        ['national_id', 'passport_number'].forEach(function (name) {
            const field = form.querySelector('[bp-field-name="' + name + '"]');
            if (field) field.style.display = name === event.target.value ? '' : 'none';
        });
    });
</script>
