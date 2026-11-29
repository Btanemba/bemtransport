<script>
    document.addEventListener('change', function (event) {
        if (!event.target.matches('select[name="city"]')) return;

        const county = event.target.form.querySelector('input[name="county"]');
        const cityCounties = @json($cityCounties);
        if (county) county.value = cityCounties[event.target.value] ?? '';
    });
</script>
