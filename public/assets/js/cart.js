(() => {
    const addresses = document.querySelector('.orders select[name="address_id"]');
    if (addresses) {
        const delivery = document.getElementById('delivery');
        const sync = () => {
            delivery.hidden = Boolean(addresses.value);
            delivery.querySelectorAll('input').forEach(input => input.required = !delivery.hidden);
        };
        addresses.addEventListener('change', sync);
        sync();
    }

    document.querySelectorAll('.orders form[method="post"]').forEach(form => {
        form.addEventListener('submit', event => {
            if (form.dataset.busy) event.preventDefault();
            else form.dataset.busy = 'true';
        });
        window.addEventListener('pageshow', () => delete form.dataset.busy);
    });
})();
