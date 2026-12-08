(function () {
    const containerKelompok = document.getElementById('daftarKelompokContainer');
    const btnTambahKelompok = document.getElementById('btnTambahKelompok');
    const btnBersihkan = document.getElementById('btnBersihkan');
    const form = document.getElementById('formStatistik');

    // Update visibilitas tombol Hapus (minimal harus ada 1 kelompok)
    function perbaruiTombolHapus() {
        if (!containerKelompok) return;
        const items = containerKelompok.querySelectorAll('.group-input-item');
        items.forEach(item => {
            const btn = item.querySelector('.btn-remove-group');
            if (btn) {
                btn.style.display = items.length > 1 ? 'inline-block' : 'none';
            }
        });
    }

    // Buat elemen input kelompok baru
    function buatItemKelompok(nama, data) {
        const div = document.createElement('div');
        div.className = 'group-input-item';
        div.innerHTML = `
            <div class="group-input-header">
                <input type="text" name="nama_kelompok[]" class="input-nama-kelompok" value="${nama}" placeholder="Nama Kelompok" required>
                <button type="button" class="btn-remove-group" title="Hapus Kelompok">Hapus</button>
            </div>
            <textarea name="data_angka[]" required placeholder="Contoh: 70, 75, 80, 80, 85, 90, 95, 100">${data}</textarea>
        `;
        const btnHapus = div.querySelector('.btn-remove-group');
        btnHapus.addEventListener('click', () => {
            div.remove();
            perbaruiTombolHapus();
        });
        return div;
    }

    // Bind tombol hapus yang sudah ada saat halaman dimuat
    if (containerKelompok) {
        containerKelompok.querySelectorAll('.btn-remove-group').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.closest('.group-input-item');
                if (item) {
                    item.remove();
                    perbaruiTombolHapus();
                }
            });
        });
    }

    // Tombol + Tambah Kelompok Data
    if (btnTambahKelompok && containerKelompok) {
        btnTambahKelompok.addEventListener('click', () => {
            const jumlahSaatIni = containerKelompok.querySelectorAll('.group-input-item').length;
            const itemBaru = buatItemKelompok(`Kelompok ${jumlahSaatIni + 1}`, '');
            containerKelompok.appendChild(itemBaru);
            perbaruiTombolHapus();
            const ta = itemBaru.querySelector('textarea');
            if (ta) ta.focus();
        });
    }

    // Tombol Bersihkan Semua
    if (btnBersihkan && containerKelompok) {
        btnBersihkan.addEventListener('click', () => {
            containerKelompok.querySelectorAll('textarea').forEach(ta => {
                ta.value = '';
            });
            const firstTa = containerKelompok.querySelector('textarea');
            if (firstTa) firstTa.focus();
        });
    }

    // Navigasi Tab Kelompok Data
    const tabButtons = document.querySelectorAll('.group-tab-btn');
    const groupPanels = document.querySelectorAll('.kelompok-panel');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const target = btn.getAttribute('data-target-group');
            groupPanels.forEach(panel => {
                if (target === 'all' || panel.getAttribute('data-group-panel') === target) {
                    panel.style.display = 'block';
                } else {
                    panel.style.display = 'none';
                }
            });

            // Redraw semua kurva yang sedang tampil
            semuaGambarKurva.forEach(fn => fn());
        });
    });

    // Penggambaran Kurva untuk Setiap Kelompok Data
    if (!window.DAFTAR_KURVA || !Array.isArray(window.DAFTAR_KURVA)) return;

    function normalPDF(x, mu, sigma) {
        const z = (x - mu) / sigma;
        return Math.exp(-0.5 * z * z);
    }

    function skewedCurve(x, skew) {
        const s = Math.max(-2.0, Math.min(2.0, skew));
        const shift = -0.45 * s;
        const dx = x - shift;
        const sigmaLeft = s > 0 ? Math.max(0.55, 1 - 0.22 * s) : 1 + 0.35 * Math.abs(s);
        const sigmaRight = s > 0 ? 1 + 0.35 * s : Math.max(0.55, 1 - 0.22 * Math.abs(s));
        const sigma = dx < 0 ? sigmaLeft : sigmaRight;
        return Math.exp(-0.5 * Math.pow(dx / sigma, 2));
    }

    function kurtCurve(x, heightFactor, sigma, power) {
        return heightFactor * Math.exp(-0.5 * Math.pow(Math.abs(x / sigma), power));
    }

    function setupHiDPICanvas(canvas) {
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();
        const cssW = rect.width || 400;
        const cssH = rect.height || 240;
        canvas.width = Math.round(cssW * dpr);
        canvas.height = Math.round(cssH * dpr);
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        return { ctx, w: cssW, h: cssH };
    }

    const semuaGambarKurva = [];

    window.DAFTAR_KURVA.forEach((info, gIdx) => {
        const skewVal = info.skewVal;
        const skewTipe = info.skewTipe;
        const kurtVal = info.kurtVal;
        const kurtTipe = info.kurtTipe;

        let showNormalSkew = true;
        let showCenterLines = true;
        let showRefKurt = true;
        let hoverSkewX = null;
        let hoverKurtX = null;

        const cSkew = document.querySelector(`.canvas-skewness[data-group="${gIdx}"]`);
        const cKurt = document.querySelector(`.canvas-kurtosis[data-group="${gIdx}"]`);

        function drawSkewness() {
            if (!cSkew || cSkew.offsetParent === null) return;
            const { ctx, w, h } = setupHiDPICanvas(cSkew);
            const padLeft = 26, padRight = 26, padTop = 30, padBottom = 34;
            const plotW = w - padLeft - padRight;
            const plotH = h - padTop - padBottom;
            const baseY = padTop + plotH;

            ctx.clearRect(0, 0, w, h);

            ctx.strokeStyle = '#cbd5e1';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padLeft, baseY);
            ctx.lineTo(w - padRight, baseY);
            ctx.stroke();

            if (showNormalSkew) {
                ctx.save();
                ctx.setLineDash([5, 4]);
                ctx.strokeStyle = '#94a3b8';
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                for (let px = 0; px <= plotW; px++) {
                    const x = -3.2 + (px / plotW) * 6.4;
                    const yVal = normalPDF(x, 0, 1.0);
                    const py = baseY - yVal * (plotH * 0.82);
                    if (px === 0) ctx.moveTo(padLeft + px, py);
                    else ctx.lineTo(padLeft + px, py);
                }
                ctx.stroke();
                ctx.restore();
            }

            ctx.save();
            ctx.beginPath();
            ctx.moveTo(padLeft, baseY);
            let peakX = padLeft + plotW / 2;
            let peakY = baseY;
            for (let px = 0; px <= plotW; px++) {
                const x = -3.2 + (px / plotW) * 6.4;
                const yVal = skewedCurve(x, skewVal);
                const py = baseY - yVal * (plotH * 0.85);
                ctx.lineTo(padLeft + px, py);
                if (py < peakY) {
                    peakY = py;
                    peakX = padLeft + px;
                }
            }
            ctx.lineTo(padLeft + plotW, baseY);
            ctx.closePath();
            ctx.fillStyle = 'rgba(37, 99, 235, 0.14)';
            ctx.fill();

            ctx.strokeStyle = '#2563eb';
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            for (let px = 0; px <= plotW; px++) {
                const x = -3.2 + (px / plotW) * 6.4;
                const yVal = skewedCurve(x, skewVal);
                const py = baseY - yVal * (plotH * 0.85);
                if (px === 0) ctx.moveTo(padLeft + px, py);
                else ctx.lineTo(padLeft + px, py);
            }
            ctx.stroke();
            ctx.restore();

            if (showCenterLines) {
                const s = Math.max(-2.0, Math.min(2.0, skewVal));
                const modeX = peakX;
                const medianX = peakX + s * (plotW * 0.045);
                const meanX = peakX + s * (plotW * 0.09);

                const lines = [
                    { x: modeX, color: '#9333ea' },
                    { x: medianX, color: '#16a34a' },
                    { x: meanX, color: '#dc2626' }
                ];
                lines.forEach(ln => {
                    const relX = -3.2 + ((ln.x - padLeft) / plotW) * 6.4;
                    const yVal = skewedCurve(relX, skewVal);
                    const topY = baseY - yVal * (plotH * 0.85);
                    ctx.save();
                    ctx.setLineDash([3, 3]);
                    ctx.strokeStyle = ln.color;
                    ctx.lineWidth = 1.4;
                    ctx.beginPath();
                    ctx.moveTo(ln.x, topY);
                    ctx.lineTo(ln.x, baseY);
                    ctx.stroke();
                    ctx.restore();
                });
            }

            if (hoverSkewX !== null && hoverSkewX >= padLeft && hoverSkewX <= w - padRight) {
                const relX = -3.2 + ((hoverSkewX - padLeft) / plotW) * 6.4;
                const yVal = skewedCurve(relX, skewVal);
                const py = baseY - yVal * (plotH * 0.85);

                ctx.save();
                ctx.strokeStyle = '#475569';
                ctx.setLineDash([2, 2]);
                ctx.beginPath();
                ctx.moveTo(hoverSkewX, padTop);
                ctx.lineTo(hoverSkewX, baseY);
                ctx.stroke();

                ctx.fillStyle = '#2563eb';
                ctx.beginPath();
                ctx.arc(hoverSkewX, py, 4.5, 0, Math.PI * 2);
                ctx.fill();

                const txt = `Z: ${relX.toFixed(2)} | Densitas: ${yVal.toFixed(2)}`;
                ctx.font = '11.5px Segoe UI, sans-serif';
                const tw = ctx.measureText(txt).width + 12;
                const tx = Math.min(w - padRight - tw, Math.max(padLeft, hoverSkewX - tw / 2));
                ctx.fillStyle = 'rgba(15, 23, 42, 0.85)';
                ctx.fillRect(tx, padTop - 4, tw, 20);
                ctx.fillStyle = '#fff';
                ctx.textAlign = 'left';
                ctx.fillText(txt, tx + 6, padTop + 10);
                ctx.restore();
            }

            ctx.fillStyle = '#475569';
            ctx.font = '11px Segoe UI, sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText('Ekor Kiri (-)', padLeft, baseY + 18);
            ctx.textAlign = 'center';
            ctx.fillText('Pusat Data', padLeft + plotW / 2, baseY + 18);
            ctx.textAlign = 'right';
            ctx.fillText('Ekor Kanan (+)', w - padRight, baseY + 18);

            ctx.fillStyle = '#0f172a';
            ctx.font = 'bold 12px Segoe UI, sans-serif';
            ctx.textAlign = 'center';
            let labelSkew = 'Kurva Simetris (Normal)';
            if (skewTipe === 'positif') labelSkew = 'Menceng Kanan / Positif (Mo < Me < x̄)';
            else if (skewTipe === 'negatif') labelSkew = 'Menceng Kiri / Negatif (x̄ < Me < Mo)';
            ctx.fillText(labelSkew, w / 2, 18);
        }

        function drawKurtosis() {
            if (!cKurt || cKurt.offsetParent === null) return;
            const { ctx, w, h } = setupHiDPICanvas(cKurt);
            const padLeft = 26, padRight = 26, padTop = 30, padBottom = 34;
            const plotW = w - padLeft - padRight;
            const plotH = h - padTop - padBottom;
            const baseY = padTop + plotH;

            ctx.clearRect(0, 0, w, h);

            ctx.strokeStyle = '#cbd5e1';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padLeft, baseY);
            ctx.lineTo(w - padRight, baseY);
            ctx.stroke();

            if (showRefKurt) {
                const refs = [
                    { color: '#dc2626', h: 0.95, s: 0.65, p: 1.5 },
                    { color: '#16a34a', h: 0.72, s: 1.00, p: 2.0 },
                    { color: '#d97706', h: 0.48, s: 1.35, p: 3.2 }
                ];
                refs.forEach(ref => {
                    ctx.save();
                    ctx.setLineDash([4, 4]);
                    ctx.strokeStyle = ref.color;
                    ctx.lineWidth = 1.4;
                    ctx.globalAlpha = 0.65;
                    ctx.beginPath();
                    for (let px = 0; px <= plotW; px++) {
                        const x = -3.2 + (px / plotW) * 6.4;
                        const yVal = kurtCurve(x, ref.h, ref.s, ref.p);
                        const py = baseY - yVal * plotH;
                        if (px === 0) ctx.moveTo(padLeft + px, py);
                        else ctx.lineTo(padLeft + px, py);
                    }
                    ctx.stroke();
                    ctx.restore();
                });
            }

            // Parameter Kurva Data Pengguna berdasarkan Koefisien Kurtosis Persentil (Normal = 0.263)
            const diffK = Math.max(-0.18, Math.min(0.22, kurtVal - 0.263));
            const scaledDiff = diffK * 12.0; // Skala visual relatif terhadap 0.263
            const dataH = Math.max(0.40, Math.min(0.96, 0.72 + scaledDiff * 0.11));
            const dataS = Math.max(0.55, Math.min(1.45, 1.00 - scaledDiff * 0.15));
            const dataP = scaledDiff >= 0 ? Math.max(1.3, 2.0 - scaledDiff * 0.2) : Math.min(3.6, 2.0 - scaledDiff * 0.6);

            ctx.save();
            ctx.beginPath();
            ctx.moveTo(padLeft, baseY);
            for (let px = 0; px <= plotW; px++) {
                const x = -3.2 + (px / plotW) * 6.4;
                const yVal = kurtCurve(x, dataH, dataS, dataP);
                const py = baseY - yVal * plotH;
                ctx.lineTo(padLeft + px, py);
            }
            ctx.lineTo(padLeft + plotW, baseY);
            ctx.closePath();
            ctx.fillStyle = 'rgba(30, 64, 175, 0.14)';
            ctx.fill();

            ctx.strokeStyle = '#1e40af';
            ctx.lineWidth = 2.6;
            ctx.beginPath();
            for (let px = 0; px <= plotW; px++) {
                const x = -3.2 + (px / plotW) * 6.4;
                const yVal = kurtCurve(x, dataH, dataS, dataP);
                const py = baseY - yVal * plotH;
                if (px === 0) ctx.moveTo(padLeft + px, py);
                else ctx.lineTo(padLeft + px, py);
            }
            ctx.stroke();
            ctx.restore();

            if (hoverKurtX !== null && hoverKurtX >= padLeft && hoverKurtX <= w - padRight) {
                const relX = -3.2 + ((hoverKurtX - padLeft) / plotW) * 6.4;
                const yVal = kurtCurve(relX, dataH, dataS, dataP);
                const py = baseY - yVal * plotH;

                ctx.save();
                ctx.strokeStyle = '#475569';
                ctx.setLineDash([2, 2]);
                ctx.beginPath();
                ctx.moveTo(hoverKurtX, padTop);
                ctx.lineTo(hoverKurtX, baseY);
                ctx.stroke();

                ctx.fillStyle = '#1e40af';
                ctx.beginPath();
                ctx.arc(hoverKurtX, py, 4.5, 0, Math.PI * 2);
                ctx.fill();

                const txt = `Simpangan: ${relX.toFixed(2)}σ | Tinggi: ${yVal.toFixed(2)}`;
                ctx.font = '11.5px Segoe UI, sans-serif';
                const tw = ctx.measureText(txt).width + 12;
                const tx = Math.min(w - padRight - tw, Math.max(padLeft, hoverKurtX - tw / 2));
                ctx.fillStyle = 'rgba(15, 23, 42, 0.85)';
                ctx.fillRect(tx, padTop - 4, tw, 20);
                ctx.fillStyle = '#fff';
                ctx.textAlign = 'left';
                ctx.fillText(txt, tx + 6, padTop + 10);
                ctx.restore();
            }

            ctx.fillStyle = '#475569';
            ctx.font = '11px Segoe UI, sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText('-3σ', padLeft, baseY + 18);
            ctx.textAlign = 'center';
            ctx.fillText('Puncak (x̄)', padLeft + plotW / 2, baseY + 18);
            ctx.textAlign = 'right';
            ctx.fillText('+3σ', w - padRight, baseY + 18);

            ctx.fillStyle = '#0f172a';
            ctx.font = 'bold 12px Segoe UI, sans-serif';
            ctx.textAlign = 'center';
            let labelKurt = 'Mesokurtik (Normal, K = 0.263)';
            if (kurtTipe === 'leptokurtik') labelKurt = 'Leptokurtik (Puncak Runcing, K > 0.263)';
            else if (kurtTipe === 'platikurtik') labelKurt = 'Platikurtik (Puncak Datar/Landai, K < 0.263)';
            ctx.fillText(labelKurt, w / 2, 18);
        }

        function bindCanvasHover(canvas, setHover, redraw) {
            if (!canvas) return;
            function updatePos(clientX) {
                const rect = canvas.getBoundingClientRect();
                setHover(clientX - rect.left);
                redraw();
            }
            canvas.addEventListener('mousemove', e => updatePos(e.clientX));
            canvas.addEventListener('touchmove', e => {
                if (e.touches.length > 0) updatePos(e.touches[0].clientX);
            }, { passive: true });
            canvas.addEventListener('mouseleave', () => { setHover(null); redraw(); });
            canvas.addEventListener('touchend', () => { setHover(null); redraw(); });
        }

        bindCanvasHover(cSkew, val => { hoverSkewX = val; }, drawSkewness);
        bindCanvasHover(cKurt, val => { hoverKurtX = val; }, drawKurtosis);

        const btnNorm = document.querySelector(`.btn-toggle-normal[data-group="${gIdx}"]`);
        if (btnNorm) {
            btnNorm.addEventListener('click', () => {
                showNormalSkew = !showNormalSkew;
                btnNorm.classList.toggle('active', showNormalSkew);
                drawSkewness();
            });
        }
        const btnCenter = document.querySelector(`.btn-toggle-pusat[data-group="${gIdx}"]`);
        if (btnCenter) {
            btnCenter.addEventListener('click', () => {
                showCenterLines = !showCenterLines;
                btnCenter.classList.toggle('active', showCenterLines);
                drawSkewness();
            });
        }
        const btnRefKurt = document.querySelector(`.btn-toggle-refkurt[data-group="${gIdx}"]`);
        if (btnRefKurt) {
            btnRefKurt.addEventListener('click', () => {
                showRefKurt = !showRefKurt;
                btnRefKurt.classList.toggle('active', showRefKurt);
                drawKurtosis();
            });
        }

        semuaGambarKurva.push(() => {
            drawSkewness();
            drawKurtosis();
        });
    });

    semuaGambarKurva.forEach(fn => fn());
    window.addEventListener('resize', () => {
        semuaGambarKurva.forEach(fn => fn());
    });
})();
