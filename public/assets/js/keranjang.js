document.addEventListener('DOMContentLoaded', () => {
    const radios = document.querySelectorAll('input[name="metode_pengambilan"]');
    const boxAlamat = document.querySelector('[data-alamat-gosend]');
    const inputAlamat = document.getElementById('alamat_kirim');

    if (!radios.length || !boxAlamat || !inputAlamat) {
        return;
    }

    const perbaruiAlamat = () => {
        const terpilih = document.querySelector('input[name="metode_pengambilan"]:checked');
        const pakaiGosend = terpilih && terpilih.value === 'gosend';

        radios.forEach((r) => {
            const label = r.closest('label');
            if (!label) return;
            const aktif = r.checked;
            label.classList.toggle('dark:bg-[#2B150A]', aktif);
            label.classList.toggle('dark:border-[#FFC21A]', aktif);
            label.classList.toggle('dark:text-white', aktif);
            label.classList.toggle('dark:bg-[#1E0E06]', !aktif);
            label.classList.toggle('dark:border-white/12', !aktif);
            label.classList.toggle('dark:text-white/70', !aktif);
        });

        boxAlamat.classList.toggle('hidden', !pakaiGosend);
        inputAlamat.required = Boolean(pakaiGosend);
    };

    radios.forEach((radio) => {
        radio.addEventListener('change', perbaruiAlamat);
    });

    perbaruiAlamat();
});