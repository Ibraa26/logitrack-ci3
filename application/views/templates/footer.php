</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    function updateClock() {
        const now = new Date();
        const options = { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
        const el = document.getElementById('liveClock');
        if (el) el.innerHTML = '<i class="bi bi-clock text-danger me-1"></i> ' + now.toLocaleDateString('id-ID', options);
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Universal QR Helper (Support Kamera Live + Foto Kamera Android via HTTP)
    window.LogiTrackQR = {
        ekstrakKode: function (rawText) {
            if (!rawText) return '';
            const trimmed = rawText.trim();
            try {
                const url = new URL(trimmed);
                const cariParam = url.searchParams.get('cari');
                if (cariParam) return cariParam.trim().toUpperCase();
            } catch (e) {}
            return trimmed.toUpperCase();
        },
        scanDariFile: async function (file, readerId, onSuccess, onError) {
            if (!file) return;
            if (typeof Html5Qrcode === 'undefined') {
                if (onError) onError('Library QR belum termuat. Periksa koneksi internet.');
                return;
            }
            try {
                const scanner = new Html5Qrcode(readerId);
                const decodedText = await scanner.scanFile(file, true);
                scanner.clear();
                if (onSuccess) onSuccess(this.ekstrakKode(decodedText));
            } catch (err) {
                if (onError) onError('QR Code tidak terbaca di foto. Pastikan label QR fokus dan terang.');
            }
        }
    };
</script>
</body>
</html>