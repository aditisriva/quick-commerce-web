document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.delivery-sidebar');
    const menuToggle = document.querySelector('[data-sidebar-toggle]');
    const onlineStatusToggle = document.getElementById('onlineStatusToggle');
    const statusModal = document.getElementById('statusModal');
    const confirmOfflineBtn = document.getElementById('confirmOfflineBtn');
    const passwordToggle = document.querySelector('.btn-show-pass');
    const passwordInput = document.getElementById('deliveryPassword');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    if (onlineStatusToggle) {
        onlineStatusToggle.addEventListener('click', function () {
            const isOnline = !onlineStatusToggle.classList.contains('offline');
            if (isOnline) {
                if (window.bootstrap) {
                    const modal = new bootstrap.Modal(statusModal);
                    modal.show();
                }
            } else {
                onlineStatusToggle.classList.remove('offline');
                onlineStatusToggle.querySelector('.status-text').textContent = 'Online';
                document.querySelector('.online-pill')?.classList.remove('offline');
                document.querySelector('.online-pill')?.querySelector('.status-dot')?.style.setProperty('color', '#1faa5b');
            }
        });
    }

    if (confirmOfflineBtn && statusModal) {
        confirmOfflineBtn.addEventListener('click', function () {
            onlineStatusToggle?.classList.add('offline');
            onlineStatusToggle?.querySelector('.status-text').textContent = 'Offline';
            document.querySelector('.online-pill')?.classList.add('offline');

            const modalInstance = bootstrap.Modal.getInstance(statusModal);
            if (modalInstance) modalInstance.hide();
        });
    }

    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            passwordToggle.innerHTML = isPassword ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });
    }
});
