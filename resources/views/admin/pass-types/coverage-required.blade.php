<script>
    document.addEventListener('DOMContentLoaded', function () {
        const code = document.querySelector('input[name="code"]');
        if (!code || !code.form) return;
        const coverage = code.form.querySelector('select[name="coverage"]');
        if (!coverage) return;
        const wrapper = coverage.closest('[bp-section="crud-field"]');

        function updateCoverageRequirement() {
            const required = code.value !== 'CARD';
            coverage.required = required;
            coverage.setAttribute('aria-required', String(required));
            if (wrapper) wrapper.classList.toggle('required', required);
        }

        code.addEventListener('input', updateCoverageRequirement);
        updateCoverageRequirement();
    });
</script>
