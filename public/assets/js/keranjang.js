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

        boxAlamat.classList.toggle('hidden', !pakaiGosend);
        inputAlamat.required = Boolean(pakaiGosend);
    };

    radios.forEach((radio) => {
        radio.addEventListener('change', perbaruiAlamat);
    });

    perbaruiAlamat();
});