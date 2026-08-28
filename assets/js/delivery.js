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

    // Function to update status UI
    function updateStatusUI(status) {
        if (!onlineStatusToggle) return;
        const statusText = onlineStatusToggle.querySelector('.status-text');
        onlineStatusToggle.dataset.currentStatus = status;

        if (status === 'online') {
            onlineStatusToggle.className = 'status-toggle online';
            if (statusText) statusText.textContent = 'Online';
        } else if (status === 'busy') {
            onlineStatusToggle.className = 'status-toggle busy';
            if (statusText) statusText.textContent = 'Busy';
        } else {
            onlineStatusToggle.className = 'status-toggle offline';
            if (statusText) statusText.textContent = 'Offline';
        }
    }

    // Function to toggle status via API
    async function toggleAvailabilityAPI(targetStatus) {
        try {
            // Get CSRF token from page meta or input if available
            const csrfInput = document.querySelector('input[name="csrf_token"]');
            const csrfToken = csrfInput ? csrfInput.value : '';

            const response = await fetch('api/toggle-availability.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    status: targetStatus,
                    csrf_token: csrfToken
                })
            });

            const data = await response.json();
            if (data.success) {
                updateStatusUI(data.availability);
            } else {
                alert(data.message || 'Could not update status');
            }
        } catch (e) {
            console.error('Error toggling status:', e);
        }
    }

    if (onlineStatusToggle) {
        onlineStatusToggle.addEventListener('click', function () {
            const currentStatus = onlineStatusToggle.dataset.currentStatus || 'offline';
            if (currentStatus === 'online' || currentStatus === 'busy') {
                if (window.bootstrap && statusModal) {
                    const modal = new bootstrap.Modal(statusModal);
                    modal.show();
                } else {
                    toggleAvailabilityAPI('offline');
                }
            } else {
                toggleAvailabilityAPI('online');
            }
        });
    }

    if (confirmOfflineBtn && statusModal) {
        confirmOfflineBtn.addEventListener('click', function () {
            toggleAvailabilityAPI('offline');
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
