<?php if (! empty($popupOperasional)): ?>
    <?php
    $popup      = $popupOperasional;
    $akanTutup  = $popup['tipe'] === 'akan_tutup';
    $judul      = $akanTutup ? 'Outlet segera tutup' : 'Outlet segera buka';
    $label      = $akanTutup ? 'Peringatan' : 'Informasi';
    $isi        = $akanTutup
        ? 'Outlet tutup pukul ' . $popup['jam'] . ' WIB. Selesaikan pesananmu sebelum jam tutup, karena pesanan baru tidak dapat dibuat setelah outlet tutup.'
        : 'Outlet buka pukul ' . $popup['jam'] . ' WIB. Kamu boleh melihat menu dulu, pemesanan bisa dilakukan begitu outlet buka.';
    ?>
    <div id="popup-operasional"
         class="hidden fixed inset-0 z-[70] items-center justify-center p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="popup-ops-judul"
         aria-describedby="popup-ops-isi"
         data-tipe="<?= esc($popup['tipe']) ?>"
         data-preview="<?= ! empty($popupPreview) ? '1' : '0' ?>">
        <div data-popup-tutup class="absolute inset-0 bg-[#3B1B0B]/80 backdrop-blur-sm"></div>

        <div class="relative w-full max-w-md overflow-hidden rounded-3xl border-2 <?= $akanTutup ? 'border-[#881313]' : 'border-[#FFC21A]' ?> bg-[#46210B] text-white shadow-2xl">
            <!-- Top accent bar -->
            <div class="h-2 <?= $akanTutup ? 'bg-[#881313]' : 'bg-[#FFC21A]' ?>"></div>

            <!-- Close button -->
            <button type="button"
                    data-popup-tutup
                    aria-label="Tutup pemberitahuan"
                    class="absolute top-5 right-4 inline-flex h-10 w-10 items-center justify-center rounded-full text-2xl leading-none text-white hover:bg-white/10 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFC21A]">
                <span aria-hidden="true">&times;</span>
            </button>

            <div class="space-y-5 p-6 pt-7 sm:p-8 sm:pt-9">
                <!-- Badge label -->
                <span class="inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-bold tracking-wide <?= $akanTutup ? 'bg-[#881313] text-white' : 'bg-[#FFC21A] text-[#3B1B0B]' ?>">
                    <?= esc($label) ?>
                </span>

                <!-- Title and countdown -->
                <div class="space-y-2 pr-10">
                    <h2 id="popup-ops-judul" class="ts-title text-2xl sm:text-3xl leading-tight text-white">
                        <?= esc($judul) ?>
                    </h2>
                    <p class="text-5xl sm:text-6xl font-bold leading-none text-[#FFC21A] tabular-nums">
                        <?= (int) $popup['menit'] ?> <span class="text-2xl sm:text-3xl">menit</span>
                    </p>
                </div>

                <!-- Description -->
                <p id="popup-ops-isi" class="text-sm sm:text-base leading-relaxed text-white/90 pr-4">
                    <?= esc($isi) ?>
                </p>

                <!-- Action button -->
                <button type="button"
                        data-popup-tutup
                        data-popup-fokus
                        class="inline-flex min-h-[52px] w-full items-center justify-center rounded-full bg-[#FFC21A] px-6 py-3.5 text-base font-bold text-[#3B1B0B] hover:bg-[#FFC21A]/90 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white shadow-lg">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var el = document.getElementById('popup-operasional');
        if (!el) return;

        var kunci = 'gm_popup_' + el.getAttribute('data-tipe');
        var preview = el.getAttribute('data-preview') === '1';
        
        // Don't show if already dismissed in this session
        try {
            if (!preview && sessionStorage.getItem(kunci)) return;
        } catch (e) {}

        var fokusAwal = document.activeElement;
        var tombolFokus = el.querySelector('[data-popup-fokus]');
        var fokusan = el.querySelectorAll('button');

        function tutup() {
            el.classList.add('hidden');
            el.classList.remove('flex');
            document.body.style.overflow = '';
            document.removeEventListener('keydown', saatTombol);
            try { sessionStorage.setItem(kunci, '1'); } catch (e) {}
            if (fokusAwal && fokusAwal.focus) fokusAwal.focus();
        }

        function saatTombol(e) {
            if (e.key === 'Escape') {
                tutup();
                return;
            }
            if (e.key === 'Tab' && fokusan.length) {
                var pertama = fokusan[0];
                var terakhir = fokusan[fokusan.length - 1];
                if (e.shiftKey && document.activeElement === pertama) {
                    e.preventDefault();
                    terakhir.focus();
                } else if (!e.shiftKey && document.activeElement === terakhir) {
                    e.preventDefault();
                    pertama.focus();
                }
            }
        }

        // Close handlers
        el.querySelectorAll('[data-popup-tutup]').forEach(function (n) {
            n.addEventListener('click', tutup);
        });

        // Show popup
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.style.overflow = 'hidden';
        document.addEventListener('keydown', saatTombol);
        
        // Focus on button after a short delay for smoother transition
        setTimeout(function() {
            if (tombolFokus) tombolFokus.focus();
        }, 100);
    })();
    </script>
<?php endif; ?>
</Content>
