document.addEventListener('DOMContentLoaded', () => {
    initProdukSelector();
    initKelompokTabs();
    initKelompokCarousels();
    initMenuCardForms();
});

function initProdukSelector() {
    const radios = document.querySelectorAll('input[name="pilihan_produk"]');
    const hiddenInputs = document.querySelectorAll('[data-hidden-produk]');

    const sinkronkanProduk = (produkId) => {
        // Update semua hidden input dengan produk yang dipilih
        hiddenInputs.forEach((input) => {
            input.value = String(produkId).trim();
        });

        // Update visual state untuk semua radio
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
        // Sinkronkan saat halaman dimuat jika sudah ada yang checked
        if (radio.checked) {
            sinkronkanProduk(radio.value);
        }
        
        // Event listener untuk perubahan radio
        radio.addEventListener('change', () => {
            if (radio.checked) {
                sinkronkanProduk(radio.value);
            }
        });
    });

    // Event delegation: klik pada label/card akan memilih produk
    document.querySelectorAll('[data-produk-card]').forEach((card) => {
        card.addEventListener('click', (event) => {
            // Hindari double-trigger jika user klik radio langsung
            const isRadioClick = event.target.closest('input[name="pilihan_produk"]');
            if (isRadioClick) {
                return;
            }
            
            const radio = card.querySelector('input[name="pilihan_produk"]');
            if (radio) {
                radio.checked = true;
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

            if (tampil) {
                const slider = sec.querySelector('[data-carousel-slider]');
                if (slider) {
                    slider.scrollLeft = 0;
                    slider.dispatchEvent(new Event('carousel:sync'));
                }
            }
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

function initKelompokCarousels() {
    document.querySelectorAll('[data-carousel-slider]').forEach((slider) => {
        const sliderId = slider.id;
        const slides = Array.from(slider.querySelectorAll('[data-carousel-slide]'));
        const total = slides.length;
        const btnPrev = document.querySelector(`[data-slide-target="${sliderId}"][data-slide-dir="prev"]`);
        const btnNext = document.querySelector(`[data-slide-target="${sliderId}"][data-slide-dir="next"]`);
        const pager = document.querySelector(`[data-carousel-pager="${sliderId}"]`);
        const dots = pager ? Array.from(pager.querySelectorAll('[data-carousel-dot]')) : [];
        const label = pager ? pager.querySelector('[data-carousel-label]') : null;

        let activeIndex = 0;
        let rafId = null;

        const setArrowState = (btn, disabled) => {
            if (!btn) return;
            btn.disabled = disabled;
            btn.classList.toggle('opacity-40', disabled);
            btn.classList.toggle('cursor-not-allowed', disabled);
        };

        const detectActiveIndex = () => {
            if (total <= 1 || !slides.length) return 0;
            const currentLeft = slider.scrollLeft;
            let closest = 0;
            let minDist = Infinity;
            slides.forEach((slide, idx) => {
                const dist = Math.abs(slide.offsetLeft - currentLeft);
                if (dist < minDist) {
                    minDist = dist;
                    closest = idx;
                }
            });
            return closest;
        };

        const syncUI = () => {
            activeIndex = detectActiveIndex();
            setArrowState(btnPrev, total <= 1 || activeIndex <= 0);
            setArrowState(btnNext, total <= 1 || activeIndex >= total - 1);

            if (label) {
                label.textContent = `${activeIndex + 1} / ${total}`;
            }

            dots.forEach((dot, idx) => {
                const isActive = idx === activeIndex;
                dot.setAttribute('aria-current', String(isActive));
                dot.classList.toggle('w-5', isActive);
                dot.classList.toggle('bg-[#881313]', isActive);
                dot.classList.toggle('dark:bg-[#FFC21A]', isActive);
                dot.classList.toggle('w-2', !isActive);
                dot.classList.toggle('bg-[#3B1B0B]/25', !isActive);
                dot.classList.toggle('dark:bg-white/25', !isActive);
            });
        };

        const goToSlide = (index) => {
            if (total <= 1) return;
            const clamped = Math.max(0, Math.min(total - 1, index));
            const targetSlide = slides[clamped];
            if (!targetSlide) return;
            slider.scrollTo({ left: targetSlide.offsetLeft, behavior: 'smooth' });
        };

        if (btnPrev) {
            btnPrev.addEventListener('click', () => goToSlide(activeIndex - 1));
        }

        if (btnNext) {
            btnNext.addEventListener('click', () => goToSlide(activeIndex + 1));
        }

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => goToSlide(idx));
        });

        slider.addEventListener('scroll', () => {
            if (rafId !== null) return;
            rafId = window.requestAnimationFrame(() => {
                syncUI();
                rafId = null;
            });
        }, { passive: true });

        slider.addEventListener('carousel:sync', syncUI);
        syncUI();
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
                const parsed = Number.parseInt(qtyInput.value, 10);
                const saatIni = Number.isNaN(parsed) ? 0 : parsed;
                const baru = Math.min(50, Math.max(0, saatIni + delta));
                qtyInput.value = String(baru);
                if (baru >= 1 && errorEl) {
                    errorEl.classList.add('hidden');
                }
            });
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const radioProduk = document.querySelector('input[name="pilihan_produk"]:checked');
            if (radioProduk && produkInput) {
                produkInput.value = String(radioProduk.value).trim();
            }

            const ukuranTerpilih = form.querySelector('input[name="ukuran"]:checked');
            const produkTerisi = produkInput && String(produkInput.value).trim() !== '';
            const jumlahDipilih = Number.parseInt(qtyInput?.value || '0', 10);

            // Validasi ketat
            if (!produkTerisi) {
                if (errorEl) {
                    errorEl.textContent = 'Pilih Pisang Nugget atau Pisang Lumpia terlebih dahulu di bagian atas.';
                    errorEl.classList.remove('hidden');
                }
                return;
            }

            if (!ukuranTerpilih) {
                if (errorEl) {
                    errorEl.textContent = 'Pilih ukuran box (M atau L) sebelum menambah ke keranjang.';
                    errorEl.classList.remove('hidden');
                }
                return;
            }

            if (jumlahDipilih < 1) {
                if (errorEl) {
                    errorEl.textContent = 'Pilih jumlah minimal 1 box sebelum menambah ke keranjang.';
                    errorEl.classList.remove('hidden');
                }
                return;
            }

            if (errorEl) errorEl.classList.add('hidden');

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && submitBtn.disabled) return;

            const teksAsli = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menambahkan...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json();

                if (data.csrf_token && data.csrf_hash) {
                    document.querySelectorAll(`input[name="${data.csrf_token}"]`).forEach((el) => {
                        el.value = data.csrf_hash;
                    });
                }

                if (!response.ok || !data.ok) {
                    if (errorEl) {
                        errorEl.textContent = data.pesan || 'Gagal menambahkan menu ke keranjang.';
                        errorEl.classList.remove('hidden');
                    }
                    return;
                }

                const badge = document.getElementById('navbar-cart-count');
                if (badge && typeof data.total_item !== 'undefined') {
                    badge.textContent = String(data.total_item);
                    badge.classList.toggle('hidden', Number(data.total_item) <= 0);
                }

                const produkRadio = document.querySelector('input[name="pilihan_produk"]:checked');
                const namaProduk = produkRadio ? (produkRadio.getAttribute('data-produk-nama') || '') : '';
                const namaMenu = form.querySelector('h3')?.textContent?.trim() || '';
                const jumlah = Number(qtyInput?.value || 1);
                const hargaSatuan = Number(ukuranTerpilih.getAttribute('data-harga') || 0);
                const subtotal = jumlah * hargaSatuan;

                tampilkanModalKeranjang({
                    ringkasan: `${jumlah}x ${namaProduk} ${namaMenu} (Box ${ukuranTerpilih.value})`.trim(),
                    subtotal: 'Rp' + subtotal.toLocaleString('id-ID'),
                    totalItem: `Total di keranjang: ${data.total_item} box`,
                });
            } catch (err) {
                if (errorEl) {
                    errorEl.textContent = 'Koneksi terganggu. Silakan coba lagi.';
                    errorEl.classList.remove('hidden');
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = teksAsli;
                }
            }
        });
    });
}

function tampilkanModalKeranjang(info) {
    const modal = document.getElementById('modal-keranjang');
    const panel = document.getElementById('modal-keranjang-panel');
    const ceklis = document.getElementById('modal-keranjang-ceklis');
    const ringkasanEl = document.getElementById('modal-keranjang-ringkasan');
    const subtotalEl = document.getElementById('modal-keranjang-subtotal');
    const totalItemEl = document.getElementById('modal-keranjang-total-item');

    if (!modal || !panel || !ceklis) return;

    if (ringkasanEl) ringkasanEl.textContent = info.ringkasan || '';
    if (subtotalEl) subtotalEl.textContent = info.subtotal || '';
    if (totalItemEl) totalItemEl.textContent = info.totalItem || '';

    const tutupModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.removeEventListener('keydown', onEsc);
    };

    const onEsc = (e) => {
        if (e.key === 'Escape') tutupModal();
    };

    if (!modal.dataset.bound) {
        modal.querySelectorAll('[data-modal-tutup]').forEach((el) => {
            el.addEventListener('click', tutupModal);
        });
        modal.dataset.bound = '1';
    }

    panel.classList.remove('gm-modal-pop');
    ceklis.classList.remove('gm-check-spin');
    void panel.offsetWidth;
    panel.classList.add('gm-modal-pop');
    ceklis.classList.add('gm-check-spin');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.addEventListener('keydown', onEsc);
}