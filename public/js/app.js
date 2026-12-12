document.addEventListener('click', (event) => {
    const roleButton = event.target.closest('[data-login-role]');
    if (roleButton) {
        const isAdmin = roleButton.dataset.loginRole === 'admin';
        document.querySelectorAll('[data-login-role]').forEach((button) => {
            const isSelected = button === roleButton;
            button.classList.toggle('active', isSelected);
            button.setAttribute('aria-pressed', String(isSelected));
        });
        const email = document.querySelector('#email');
        const label = document.querySelector('[data-login-button]');
        const roleValue = document.querySelector('[data-login-role-value]');
        if (email && label) {
            label.textContent = isAdmin ? 'Admin-Login' : 'User-Login';
        }
        if (roleValue) roleValue.value = isAdmin ? 'admin' : 'user';
    }

    if (event.target.closest('[data-toggle-password]')) {
        const input = document.querySelector('#password');
        if (input) input.type = input.type === 'password' ? 'text' : 'password';
    }

    if (event.target.closest('[data-menu-toggle]')) {
        document.querySelector('#sidebar')?.classList.add('open');
        document.querySelector('.mobile-scrim')?.classList.add('visible');
    }
    if (event.target.closest('[data-close-menu]')) {
        document.querySelector('#sidebar')?.classList.remove('open');
        document.querySelector('.mobile-scrim')?.classList.remove('visible');
    }

    const open = event.target.closest('[data-open-modal]');
    if (open) document.getElementById(open.dataset.openModal)?.showModal();
    if (event.target.closest('[data-close-modal]')) event.target.closest('dialog')?.close();

    const confirmForm = event.target.closest('form[data-confirm]');
    if (confirmForm && !window.confirm(confirmForm.dataset.confirm)) event.preventDefault();
});

document.addEventListener('click', (event) => {
    const dialog = event.target.closest('dialog');
    if (dialog && event.target === dialog) dialog.close();
});
