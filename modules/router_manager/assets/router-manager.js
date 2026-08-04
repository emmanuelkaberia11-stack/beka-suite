document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('[data-test-router]');
    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        button.disabled = true;
        button.textContent = 'Testing...';
        window.setTimeout(() => {
            button.disabled = false;
            button.textContent = 'Test API';
        }, 1200);
    });
});
