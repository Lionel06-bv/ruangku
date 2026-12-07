(function() {
    'use strict';

    const nav = document.querySelector('.rk-nav');
    if(nav) {
        const cekGulir = () => nav.classList.toggle('is-scrolled', window.scrollY > 8);
        cekGulir();
        window.addEventListener('scroll', cekGulir, { passive: true });
    }

    document.querySelectorAll('.rk-toast').forEach((toast, i) => {
        const tutup = () => {
            toast.classList.add('keluar');
            toast.addEventListener('animationend', () => toast.remove(), { once: true });
        };
        toast.querySelector('.btn-close')?.addEventListener('click', tutup);
        setTimeout(tutup, 6500 + i * 600);
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if(!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    const formPinjam = document.querySelector('[data-form-pinjam]');
    if(formPinjam) {
        const mulai = formPinjam.querySelector('[name="jam_mulai"]');
        const selesai = formPinjam.querySelector('[name="jam_selesai"]');
        const keluaran = formPinjam.querySelector('[data-durasi]');
        const teks = {
            jam: keluaran?.dataset.labelJam || 'jam',
            menit: keluaran?.dataset.labelMenit || 'menit',
            kosong: keluaran?.dataset.labelKosong || '',
        };
        const keMenit = (hhmm) => {
            const [h, m] = hhmm.split(':').map(Number);
            return h * 60 + m;
        };
        const perbarui = () => {
            Array.from(selesai.options).forEach((opsi) => {
                if(!opsi.value) return;
                opsi.disabled = mulai.value !== '' && keMenit(opsi.value) <= keMenit(mulai.value);
            });
            if(selesai.selectedOptions[0]?.disabled) {
                selesai.value = '';
            }
            if(!keluaran) return;
            if(!mulai.value || !selesai.value) {
                keluaran.querySelector('span').textContent = teks.kosong;
                return;
            }
            const total = keMenit(selesai.value) - keMenit(mulai.value);
            const jam = Math.floor(total / 60);
            const menit = total % 60;
            const bagian = [];
            if(jam) bagian.push(jam + ' ' + teks.jam);
            if(menit) bagian.push(menit + ' ' + teks.menit);
            keluaran.querySelector('span').textContent = bagian.join(' ');
        };
        mulai.addEventListener('change', perbarui);
        selesai.addEventListener('change', perbarui);
        perbarui();
    }

    const kolomOrganisasi = document.querySelector('[data-kolom-organisasi]');
    if(kolomOrganisasi) {
        const pilihan = document.querySelectorAll('input[name="tipe_peminjam"]');
        const atur = () => {
            const terpilih = document.querySelector('input[name="tipe_peminjam"]:checked');
            const tampil = terpilih && terpilih.value === 'organisasi';
            kolomOrganisasi.hidden = !tampil;
            kolomOrganisasi.querySelector('input').required = tampil;
        };
        pilihan.forEach((p) => p.addEventListener('change', atur));
        atur();
    }

    const inputFoto = document.querySelector('[data-input-foto]');
    if(inputFoto) {
        const wadah = document.querySelector('[data-pratinjau-foto]');
        inputFoto.addEventListener('change', () => {
            const file = inputFoto.files[0];
            if(!file || !wadah) return;
            const url = URL.createObjectURL(file);
            wadah.innerHTML = '';
            const img = document.createElement('img');
            img.src = url;
            img.alt = '';
            wadah.appendChild(img);
        });
    }

    document.querySelectorAll('[data-isi-akun]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const form = document.querySelector('[data-form-login]');
            form.querySelector('[name="email"]').value = tombol.dataset.isiAkun;
            form.querySelector('[name="password"]').value = 'password';
            form.querySelector('[name="email"]').focus();
        });
    });

    const modalTolak = document.getElementById('modalTolak');
    if(modalTolak) {
        modalTolak.addEventListener('show.bs.modal', (e) => {
            const pemicu = e.relatedTarget;
            const form = modalTolak.querySelector('form');
            form.action = pemicu.dataset.action;
            modalTolak.querySelector('[data-nama-peminjam]').textContent = pemicu.dataset.nama;
            modalTolak.querySelector('textarea').value = '';
        });
        modalTolak.addEventListener('shown.bs.modal', () => modalTolak.querySelector('textarea').focus());
    }
})();
