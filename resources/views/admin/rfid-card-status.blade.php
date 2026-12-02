<script>
    document.addEventListener('DOMContentLoaded', function () {
        const status = document.querySelector('select[name="status"]');
        if (!status || !status.form) return;
        const issuedAt = status.form.querySelector('[name="issued_at"]');
        let automaticIssueTime = null;

        function updateRequiredFields() {
            const required = status.value !== 'unassigned';

            ['person_id', 'issued_at'].forEach(function (name) {
                const field = status.form.querySelector('[name="' + name + '"]');
                if (!field) return;

                const wrapper = field.closest('[bp-section="crud-field"]');
                const search = name === 'person_id' && wrapper ? wrapper.querySelector('.rfid-person-search') : null;
                field.required = required && !search;
                if (search) search.required = required;
                if (wrapper) wrapper.classList.toggle('required', required);
            });
        }

        function updateIssueTime() {
            if (!issuedAt) return;

            const active = status.value === 'active';
            issuedAt.readOnly = active;
            issuedAt.style.backgroundColor = active ? '#e9ecef' : '';

            if (active && !issuedAt.value) {
                const currentTime = new Date();
                automaticIssueTime = new Date(currentTime.getTime() - currentTime.getTimezoneOffset() * 60000)
                    .toISOString().slice(0, 16);
                issuedAt.value = automaticIssueTime;
            } else if (status.value === 'unassigned' && issuedAt.value === automaticIssueTime) {
                issuedAt.value = '';
                automaticIssueTime = null;
            }
        }

        status.addEventListener('change', updateRequiredFields);
        status.addEventListener('change', updateIssueTime);
        updateRequiredFields();
        updateIssueTime();

    });
</script>
