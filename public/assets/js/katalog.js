const cartState = {
    map: {},
    toastTimer: null,
};

document.addEventListener('DOMContentLoaded', () => {
    cartState.map = Object.assign({}, window.GM_CART_MAP || {});
    initProdukSelector();
    initKelompokTabs();
    initKelompokCarousels();
    initMenuCardForms();
    syncAllMenuCards();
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
            label.classList.toggle('dark:border-[#FFC21A]', terpilih);
            label.classList.toggle('border-[#E8D7B6]', !terpilih);
            label.classList.toggle('dark:border-white/12', !terpilih);
        });

        syncAllMenuCards();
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

function syncCsrf(data) {
    if (data && data.csrf_token && data.csrf_hash) {
        window.GM_CSRF = { name: data.csrf_token, hash: data.csrf_hash };
        document.querySelectorAll(`input[name="${data.csrf_token}"]`).forEach((el) => {
            el.value = data.csrf_hash;
        });
    }
}

function updateCartBadge(totalItem) {
    const badge = document.getElementById('navbar-cart-count');
    if (badge && typeof totalItem !== 'undefined') {
        badge.textContent = String(totalItem);
        badge.classList.toggle('hidden', Number(totalItem) <= 0);
    }
}

function showToast(pesan) {
    const toast = document.getElementById('gm-toast');
    if (!toast || !pesan) return;

    toast.textContent = pesan;
    toast.classList.remove('opacity-0', 'translate-y-2');
    toast.classList.add('opacity-100', 'translate-y-0');

    if (cartState.toastTimer) {
        window.clearTimeout(cartState.toastTimer);
    }
    cartState.toastTimer = window.setTimeout(() => {
        toast.classList.remove('opacity-100', 'translate-y-0');
        toast.classList.add('opacity-0', 'translate-y-2');
    }, 2200);
}

function getActiveProdukId(form) {
    const radioProduk = document.querySelector('input[name="pilihan_produk"]:checked');
    const produkInput = form.querySelector('[data-hidden-produk]');
    if (radioProduk) {
        const val = String(radioProduk.value).trim();
        if (produkInput) produkInput.value = val;
        return val;
    }
    return produkInput ? String(produkInput.value).trim() : '';
}

function getComboKey(produkId, menuId, ukuran) {
    return `${produkId}_${menuId}_${String(ukuran).toUpperCase()}`;
}

function syncCardState(form, autoCheckExisting = false) {
    const produkId = getActiveProdukId(form);
    const menuId = form.querySelector('input[name="menu_id"]')?.value || '';
    const hargaEl = form.querySelector('[data-harga-display]');
    const addBtn = form.querySelector('[data-cart-add-btn]');
    const stepper = form.querySelector('[data-cart-stepper]');
    const qtyEl = form.querySelector('[data-stepper-qty]');

    let ukuranRadio = form.querySelector('input[name="ukuran"]:checked');

    if (!ukuranRadio && autoCheckExisting && produkId && menuId) {
        const entryM = cartState.map[getComboKey(produkId, menuId, 'M')];
        const entryL = cartState.map[getComboKey(produkId, menuId, 'L')];
        if (entryM && entryM.jumlah >= 1) {
            ukuranRadio = form.querySelector('input[name="ukuran"][value="M"]');
        } else if (entryL && entryL.jumlah >= 1) {
            ukuranRadio = form.querySelector('input[name="ukuran"][value="L"]');
        }
        if (ukuranRadio) {
            ukuranRadio.checked = true;
        }
    }

    if (ukuranRadio && hargaEl) {
        const harga = Number(ukuranRadio.getAttribute('data-harga'));
        hargaEl.textContent = 'Rp' + harga.toLocaleString('id-ID');
    } else if (hargaEl && hargaEl.dataset.hargaDefault) {
        hargaEl.textContent = hargaEl.dataset.hargaDefault;
    }

    const comboKey = produkId && menuId && ukuranRadio
        ? getComboKey(produkId, menuId, ukuranRadio.value)
        : '';
    const entry = comboKey ? cartState.map[comboKey] : null;
    const qty = entry ? Number(entry.jumlah || 0) : 0;

    if (addBtn && stepper && qtyEl) {
        if (qty >= 1) {
            addBtn.classList.remove('flex');
            addBtn.classList.add('hidden');
            stepper.classList.remove('hidden');
            stepper.classList.add('grid');
            qtyEl.textContent = String(qty);
        } else {
            stepper.classList.remove('grid');
            stepper.classList.add('hidden');
            addBtn.classList.remove('hidden');
            addBtn.classList.add('flex');
        }
    }
}

function syncAllMenuCards(autoCheckExisting = false) {
    document.querySelectorAll('[data-menu-form]').forEach((form) => {
        syncCardState(form, autoCheckExisting);
    });
}

async function postCartAction(url, payload) {
    const body = new FormData();
    Object.entries(payload).forEach(([k, v]) => body.append(k, String(v)));

    if (window.GM_CSRF && window.GM_CSRF.name && window.GM_CSRF.hash) {
        body.append(window.GM_CSRF.name, window.GM_CSRF.hash);
    }

    const response = await fetch(url, {
        method: 'POST',
        body,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    });

    const data = await response.json();
    syncCsrf(data);
    return { response, data };
}

function initMenuCardForms() {
    const urls = window.GM_CART_URLS || {};

    document.querySelectorAll('[data-menu-form]').forEach((form) => {
        const errorEl = form.querySelector('[data-form-error]');
        const addBtn = form.querySelector('[data-cart-add-btn]');
        const btnMinus = form.querySelector('[data-stepper-minus]');
        const btnPlus = form.querySelector('[data-stepper-plus]');
        const menuId = form.querySelector('input[name="menu_id"]')?.value || '';
        const catatanInput = form.querySelector('input[name="catatan"]');

        let isBusy = false;

        const setBusy = (busy) => {
            isBusy = busy;
            if (addBtn) addBtn.disabled = busy;
            if (btnMinus) btnMinus.disabled = busy;
            if (btnPlus) btnPlus.disabled = busy;
        };

        const showError = (msg) => {
            if (!errorEl) return;
            errorEl.textContent = msg;
            errorEl.classList.remove('hidden');
        };

        const clearError = () => {
            if (errorEl) errorEl.classList.add('hidden');
        };

        form.querySelectorAll('input[name="ukuran"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                clearError();
                syncCardState(form);
            });
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (isBusy) return;

            const produkId = getActiveProdukId(form);
            const ukuranRadio = form.querySelector('input[name="ukuran"]:checked');

            if (!produkId) {
                showError('Pilih Pisang Nugget atau Pisang Lumpia terlebih dahulu.');
                return;
            }
            if (!ukuranRadio) {
                showError('Pilih ukuran Box M atau Box L terlebih dahulu.');
                return;
            }

            clearError();
            setBusy(true);

            try {
                const { response, data } = await postCartAction(urls.tambah || form.action, {
                    produk_id: produkId,
                    menu_id: menuId,
                    ukuran: ukuranRadio.value,
                    jumlah: 1,
                    catatan: catatanInput ? catatanInput.value.trim() : '',
                });

                if (!response.ok || !data.ok) {
                    showError(data.pesan || 'Gagal menambahkan menu ke keranjang.');
                    return;
                }

                const comboKey = getComboKey(produkId, menuId, ukuranRadio.value);
                cartState.map[comboKey] = {
                    key: data.key,
                    jumlah: Math.max(1, Number(data.jumlah || 1)),
                };

                syncCardState(form);
                updateCartBadge(data.total_item);
                const namaMenu = form.querySelector('h3')?.textContent?.trim() || 'Item';
                showToast(`${namaMenu} (Box ${ukuranRadio.value}) ditambahkan ke keranjang.`);
            } catch (err) {
                showError('Koneksi terganggu. Silakan coba lagi.');
            } finally {
                setBusy(false);
            }
        });

        if (btnPlus) {
            btnPlus.addEventListener('click', async () => {
                if (isBusy) return;
                const produkId = getActiveProdukId(form);
                const ukuranRadio = form.querySelector('input[name="ukuran"]:checked');
                if (!produkId || !ukuranRadio) return;

                const comboKey = getComboKey(produkId, menuId, ukuranRadio.value);
                const entry = cartState.map[comboKey];
                if (!entry || !entry.key) return;

                const nextQty = Math.min(50, Number(entry.jumlah || 0) + 1);
                clearError();
                setBusy(true);

                try {
                    const { response, data } = await postCartAction(urls.ubah, {
                        key: entry.key,
                        jumlah: nextQty,
                    });

                    if (!response.ok || !data.ok) {
                        showError(data.pesan || 'Gagal memperbarui jumlah.');
                        return;
                    }

                    cartState.map[comboKey] = {
                        key: data.key || entry.key,
                        jumlah: Number(data.jumlah || nextQty),
                    };

                    syncCardState(form);
                    updateCartBadge(data.total_item);
                } catch (err) {
                    showError('Koneksi terganggu. Silakan coba lagi.');
                } finally {
                    setBusy(false);
                }
            });
        }

        if (btnMinus) {
            btnMinus.addEventListener('click', async () => {
                if (isBusy) return;
                const produkId = getActiveProdukId(form);
                const ukuranRadio = form.querySelector('input[name="ukuran"]:checked');
                if (!produkId || !ukuranRadio) return;

                const comboKey = getComboKey(produkId, menuId, ukuranRadio.value);
                const entry = cartState.map[comboKey];
                if (!entry || !entry.key) return;

                const nextQty = Number(entry.jumlah || 0) - 1;
                clearError();
                setBusy(true);

                try {
                    if (nextQty <= 0) {
                        const { response, data } = await postCartAction(urls.hapus, {
                            key: entry.key,
                        });

                        if (!response.ok || !data.ok) {
                            showError(data.pesan || 'Gagal menghapus item.');
                            return;
                        }

                        delete cartState.map[comboKey];
                        syncCardState(form);
                        updateCartBadge(data.total_item);
                        showToast('Item dihapus dari keranjang.');
                    } else {
                        const { response, data } = await postCartAction(urls.ubah, {
                            key: entry.key,
                            jumlah: nextQty,
                        });

                        if (!response.ok || !data.ok) {
                            showError(data.pesan || 'Gagal memperbarui jumlah.');
                            return;
                        }

                        cartState.map[comboKey] = {
                            key: data.key || entry.key,
                            jumlah: Number(data.jumlah || nextQty),
                        };
                        syncCardState(form);
                        updateCartBadge(data.total_item);
                    }
                } catch (err) {
                    showError('Koneksi terganggu. Silakan coba lagi.');
                } finally {
                    setBusy(false);
                }
            });
        }
    });

    // Auto-select ukuran jika varian sudah ada di keranjang saat halaman dimuat ulang
    syncAllMenuCards(true);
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