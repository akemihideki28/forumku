// resources/js/notifications.js
// Polling notifikasi — cek jumlah notif belum dibaca tiap 5 detik

document.addEventListener('DOMContentLoaded', function () {
    const badge = document.getElementById('notif-badge');
    const navLink = document.getElementById('notif-nav-link');

    // Kalau elemen tidak ada di halaman ini, skip
    if (!badge || !navLink) return;

    const UNREAD_COUNT_URL = navLink.dataset.unreadUrl;
    const POLL_INTERVAL = 5000; // 5 detik

    async function cekNotifikasiBaru() {
        try {
            const res = await fetch(UNREAD_COUNT_URL, {
                headers: { 'Accept': 'application/json' },
            });

            if (!res.ok) return;

            const data = await res.json();
            updateBadge(data.count);

        } catch (err) {
            // Diam saja kalau gagal, coba lagi di polling berikutnya
            console.error('Gagal cek notifikasi:', err);
        }
    }

    function updateBadge(count) {
        if (count > 0) {
            badge.textContent = count;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }

    // Jalankan polling
    setInterval(cekNotifikasiBaru, POLL_INTERVAL);
});