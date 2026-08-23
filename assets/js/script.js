document.addEventListener('DOMContentLoaded', function () {
    const qtyButtons = document.querySelectorAll('[data-qty-adjust]');
    qtyButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const target = document.querySelector(this.dataset.qtyAdjust);
            if (!target) return;
            let current = parseInt(target.textContent.trim(), 10) || 1;
            const step = this.dataset.step === 'minus' ? -1 : 1;
            current = Math.max(1, current + step);
            target.textContent = current;
        });
    });

    const wishlistButtons = document.querySelectorAll('.wishlist-btn');
    wishlistButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const icon = this.querySelector('i');
            if (!icon) return;
            if (icon.classList.contains('bi-heart-fill')) {
                icon.classList.remove('bi-heart-fill');
                icon.classList.add('bi-heart');
                button.style.background = 'rgba(255,255,255,0.9)';
            } else {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
                button.style.background = 'rgba(239, 68, 68, 0.08)';
            }
        });
    });

    const otpInputs = document.querySelectorAll('.otp-boxes input');
    otpInputs.forEach(function (input, index) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
            if (this.value && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Backspace' && !this.value && index > 0) {
                otpInputs[index - 1].focus();
            }
        });
    });

    const cartButtons = document.querySelectorAll('[data-add-cart]');
    cartButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const cartCount = document.querySelector('.cart-count');
            if (!cartCount) return;
            const current = parseInt(cartCount.textContent.trim(), 10) || 0;
            cartCount.textContent = current + 1;
            const originalText = button.textContent.trim();
            button.textContent = 'Added';
            button.disabled = true;
            setTimeout(function () {
                button.textContent = originalText;
                button.disabled = false;
            }, 900);
        });
    });
});
