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

    const fields = document.getElementById('card-fields');
    if (fields) {
        const form = fields.form;
        const card = form.querySelector('[value="card"]');
        const result = form.elements.simulation;
        const note = document.getElementById('test-note');
        const hint = note.textContent;
        const holder = document.getElementById('test-holder');
        const number = document.getElementById('test-number');
        const expiry = document.getElementById('test-expiry');
        const security = document.getElementById('test-security');
        const inputs = [holder, number, expiry, security];
        // Only the three designated sandbox patterns are eligible.
        const samples = {
            visa: () => '42'.repeat(8),
            mastercard: () => '5'.repeat(12) + '4'.repeat(4),
            decline: () => '4' + '0'.repeat(14) + '2'
        };
        const testExpiry = '12/' + String(new Date().getFullYear() + 2).slice(-2);
        const testCode = () => [1, 2, 3].join('');
        const clear = () => {
            for (const input of inputs) {
                input.value = '';
                input.setCustomValidity('');
            }
            result.disabled = true;
            result.value = '';
            note.textContent = hint;
        };
        const sync = () => {
            clear();
            fields.hidden = fields.disabled = !card.checked;
            document.getElementById('cash-note').hidden = card.checked;
        };
        card.disabled = false;
        form.querySelectorAll('[name="payment"]').forEach(input => input.addEventListener('change', sync));
        window.addEventListener('pageshow', sync);
        window.addEventListener('pagehide', clear);
        sync();

        const format = (input, length, group, separator) => {
            const digits = input.value.replace(/\D/g, '').slice(0, length);
            input.value = digits.match(group)?.join(separator) || '';
        };
        function validate() {
            const scenario = Object.keys(samples).find(key => samples[key]() === number.value.replace(/ /g, ''));
            holder.setCustomValidity(holder.value.trim() === 'Test Shopper' ? '' : 'Use the sample cardholder name Test Shopper.');
            number.setCustomValidity(scenario ? '' : 'Choose a designated Visa or Mastercard test number.');
            expiry.setCustomValidity(expiry.value === testExpiry ? '' : 'Use the test expiration date ' + testExpiry + '.');
            security.setCustomValidity(security.value === testCode() ? '' : 'Choose a test card to restore the sample security code.');
            note.textContent = scenario ? {visa:'Visa test card', mastercard:'Mastercard test card',
                decline:'Visa decline test. This will not create an order.'}[scenario] : hint;
            return scenario;
        }
        fields.addEventListener('input', event => {
            if (event.target === number) format(number, 16, /\d{1,4}/g, ' ');
            if (event.target === expiry) format(expiry, 4, /\d{1,2}/g, '/');
            if (event.target === security) format(security, 3, /\d/g, '');
            validate();
        });
        fields.querySelectorAll('[data-test]').forEach(button => button.addEventListener('click', () => {
            holder.value = 'Test Shopper';
            number.value = samples[button.dataset.test]();
            format(number, 16, /\d{1,4}/g, ' ');
            expiry.value = testExpiry;
            security.value = testCode();
            validate();
        }));
        form.addEventListener('submit', event => {
            if (form.dataset.busy) return;
            if (!card.checked || event.submitter?.value === 'coupon') {
                clear();
                return;
            }
            const scenario = validate();
            if (!form.reportValidity() || !scenario) {
                event.preventDefault();
                return;
            }
            clear();
            result.value = result.dataset[scenario];
            result.disabled = false;
        });
    }

    document.querySelectorAll('.orders form[method="post"]').forEach(form => {
        form.addEventListener('submit', event => {
            if (event.defaultPrevented || form.dataset.busy) event.preventDefault();
            else form.dataset.busy = 'true';
        });
        window.addEventListener('pageshow', () => delete form.dataset.busy);
    });
})();
