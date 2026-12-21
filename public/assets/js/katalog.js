document.addEventListener('DOMContentLoaded', () => {
    initProdukSelector();
    initKelompokTabs();
    initMenuCardForms();
});

function initProdukSelector() {
    const radios = document.querySelectorAll('input[name="pilihan_produk"]');
    const hiddenInputs = document.querySelectorAll('[data-hidden-produk]');

    const sinkronkanProduk = (produkId) => {
        hiddenInputs.forEach((input) => {
            input.value = produkId;
        });

        radios.forEach((radio) => {
            const label = radio.closest('[data-produk-card]');
            if (!label) return;
            const terpilih = radio.checked;
            label.classList.toggle('border-[#881313]', terpilih);
            label.classList.toggle('bg-[#FFC21A]', terpilih);
            label.classList.toggle('border-[#E8D7B6]', !terpilih);
            label.classList.toggle('bg-white', !terpilih);
        });
    };

    radios.forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio.checked) {
                sinkronkanProduk(radio.value);
            }
        });
    });
}

function initKelompokTabs() {
    const buttons = document.querySelectorAll('[data-filter-kelompok]');
    const sections = document.querySelectorAll('[data-kelompok-section]');

    const pilihKelompok = (target) => {
        buttons.forEach((btn) => {
            const aktif = btn.getAttribute('data-filter-kelompok') === target;
            btn.setAttribute('aria-pressed', String(aktif));
            btn.classList.toggle('bg-[#FFC21A]', aktif);
            btn.classList.toggle('text-[#3B1B0B]', aktif);
            btn.classList.toggle('font-bold', aktif);
            btn.classList.toggle('bg-white', !aktif);
            btn.classList.toggle('text-[#5C2E11]', !aktif);
            btn.classList.toggle('border', !aktif);
            btn.classList.toggle('border-[#E8D7B6]', !aktif);
            btn.classList.toggle('dark:bg-[#2B150A]', !aktif);
            btn.classList.toggle('dark:border-white/12', !aktif);
            btn.classList.toggle('dark:text-white', !aktif);
        });

        sections.forEach((sec) => {
            const nama = sec.getAttribute('data-kelompok-section');
            const tampil = target === 'semua' || nama === target;
            sec.classList.toggle('hidden', !tampil);
        });

        if (typeof ScrollTrigger !== 'undefined') {
            ScrollTrigger.refresh();
        }
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            pilihKelompok(btn.getAttribute('data-filter-kelompok'));
        });
    });
}

function initMenuCardForms() {
    document.querySelectorAll('[data-menu-form]').forEach((form) => {
        const hargaEl = form.querySelector('[data-harga-display]');
        const qtyInput = form.querySelector('input[name="jumlah"]');
        const errorEl = form.querySelector('[data-form-error]');
        const produkInput = form.querySelector('[data-hidden-produk]');

        form.querySelectorAll('input[name="ukuran"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                if (radio.checked && hargaEl) {
                    const harga = Number(radio.getAttribute('data-harga'));
                    hargaEl.textContent = 'Rp' + harga.toLocaleString('id-ID');
                }
                if (errorEl) {
                    errorEl.classList.add('hidden');
                }
            });
        });

        form.querySelectorAll('[data-qty-btn]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!qtyInput) return;
                const delta = Number(btn.getAttribute('data-qty-btn'));
                const saatIni = Number(qtyInput.value) || 1;
                const baru = Math.min(50, Math.max(1, saatIni + delta));
                qtyInput.value = String(baru);
            });
        });

        form.addEventListener('submit', (event) => {
            const ukuranTerpilih = form.querySelector('input[name="ukuran"]:checked');
            const produkTerisi = produkInput && produkInput.value.trim() !== '';

            if (!produkTerisi || !ukuranTerpilih) {
                event.preventDefault();
                if (errorEl) {
                    errorEl.textContent = !produkTerisi
                        ? 'Pilih Pisang Nugget atau Pisang Lumpia terlebih dahulu di bagian atas.'
                        : 'Pilih ukuran box (M atau L) sebelum menambah ke keranjang.';
                    errorEl.classList.remove('hidden');
                }
            }
        });
    });
}