document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.admin-sidebar');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
        button.addEventListener('click', function () {
            const target = button.getAttribute('data-bs-target');
            if (target) {
                const modal = document.querySelector(target);
                if (modal) {
                    modal.classList.add('show');
                    modal.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            }
        });
    });

    document.querySelectorAll('.btn-close, .modal .btn-secondary').forEach(btn => {
        btn.addEventListener('click', function () {
            const modal = btn.closest('.modal');
            if (modal) {
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
            }
        });
    });

    const passwordToggle = document.querySelector('[data-password-toggle]');
    if (passwordToggle) {
        const input = passwordToggle.closest('.input-group').querySelector('input');
        passwordToggle.addEventListener('click', function () {
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            this.classList.toggle('bi-eye', visible);
            this.classList.toggle('bi-eye-slash', !visible);
        });
    }

    const toast = document.querySelector('.toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.remove('show');
        }, 2500);
    }
});
