document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('[data-scan-router]');
    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        button.disabled = true;
        button.textContent = 'Scanning...';
        window.setTimeout(() => {
            button.disabled = false;
            button.textContent = 'Run Manual Scan';
        }, 800);
    });
});
