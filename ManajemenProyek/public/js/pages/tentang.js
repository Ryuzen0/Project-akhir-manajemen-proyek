        (function() {
            // Tanggal berdiri masjid — ganti sesuai tanggal asli (format: YYYY, MM-1, DD, HH, MM, SS)
            // Contoh: 17 Agustus 1995 pukul 00:00 WIB
            const BERDIRI = new Date(2025, 03, 18, 08, 25, 0); // Bulan 03 = April (0-indexed)

            function pad(n) {
                return String(n).padStart(2, '0');
            }

            function updateCounter() {
                const now = new Date();
                let delta = Math.floor((now - BERDIRI) / 1000); // detik total

                const TAHUN = Math.floor(delta / (365.25 * 24 * 3600));
                delta -= Math.floor(TAHUN * 365.25 * 24 * 3600);

                const BULAN = Math.floor(delta / (30.44 * 24 * 3600));
                delta -= Math.floor(BULAN * 30.44 * 24 * 3600);

                const HARI = Math.floor(delta / (24 * 3600));
                delta -= HARI * 24 * 3600;

                const JAM = Math.floor(delta / 3600);
                delta -= JAM * 3600;

                const MENIT = Math.floor(delta / 60);
                const DETIK = delta % 60;

                document.getElementById('cTahun').textContent = pad(TAHUN);
                document.getElementById('cBulan').textContent = pad(BULAN);
                document.getElementById('cHari').textContent = pad(HARI);
                document.getElementById('cJam').textContent = pad(JAM);
                document.getElementById('cMenit').textContent = pad(MENIT);
                document.getElementById('cDetik').textContent = pad(DETIK);
                document.querySelector('.ps-num.year').textContent = TAHUN +
                "+"; // Update tahun pengabdian di stats juga
            }

            updateCounter();
            setInterval(updateCounter, 1000);
        })();
    
