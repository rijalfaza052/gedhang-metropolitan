// Alur pemesanan 100% Ambil di Tempat (Pickup Only) + Modal konfirmasi hapus item.
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('cart-confirm-modal');
    const titleEl = document.getElementById('cart-confirm-title');
    const msgEl = document.getElementById('cart-confirm-message');
    const okBtn = document.getElementById('cart-confirm-ok');

    if (!modal || !titleEl || !msgEl || !okBtn) {
        return;
    }

    let pendingAction = null;

    const closeModal = () => {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        pendingAction = null;
    };

    const openModal = (title, message, onConfirm) => {
        titleEl.textContent = title;
        msgEl.textContent = message;
        pendingAction = onConfirm;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        okBtn.focus();
    };

    modal.querySelectorAll('[data-cart-modal-close]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    okBtn.addEventListener('click', () => {
        const action = pendingAction;
        closeModal();
        if (typeof action === 'function') {
            action();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    // Intersep tombol Hapus pada tiap item keranjang
    document.querySelectorAll('[data-cart-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const nama = form.getAttribute('data-item-name') || 'menu ini';
            openModal(
                'Hapus Item',
                `Hapus ${nama} dari keranjang?`,
                () => HTMLFormElement.prototype.submit.call(form)
            );
        });
    });

    // Intersep tombol "-" saat qty sedang 1 (turun ke 0)
    document.querySelectorAll('[data-cart-qty-zero]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.preventDefault();
            const form = btn.closest('form');
            if (!form) return;
            const nama = btn.getAttribute('data-item-name') || 'menu ini';
            openModal(
                'Hapus Item',
                `Hapus ${nama} dari keranjang?`,
                () => {
                    let hiddenJumlah = form.querySelector('input[type="hidden"][name="jumlah"]');
                    if (!hiddenJumlah) {
                        hiddenJumlah = document.createElement('input');
                        hiddenJumlah.type = 'hidden';
                        hiddenJumlah.name = 'jumlah';
                        form.appendChild(hiddenJumlah);
                    }
                    hiddenJumlah.value = '0';
                    HTMLFormElement.prototype.submit.call(form);
                }
            );
        });
    });
});
