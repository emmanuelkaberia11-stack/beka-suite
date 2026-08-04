document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-provision-form]');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        form.querySelector('button[type="submit"]').textContent = 'Generating...';
    });
});
