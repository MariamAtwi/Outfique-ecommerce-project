document.querySelectorAll('[data-show]').forEach(button => {
    button.onclick = () => {
        const input = button.previousElementSibling;
        input.type = input.type === 'password' ? 'text' : 'password';
        button.setAttribute('aria-label', input.type === 'text' ? 'Hide password' : 'Show password');
    };
});
document.querySelectorAll('[data-delete]').forEach(button => {
    button.onclick = () => confirm('Delete this address?');
});
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', event => {
        if (form.dataset.busy) event.preventDefault();
        form.dataset.busy = '1';
    });
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form').forEach(form => delete form.dataset.busy);
});
