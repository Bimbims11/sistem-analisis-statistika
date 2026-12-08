(function () {
    const containerKelompok = document.getElementById('daftarKelompokContainerKlp');
    const btnTambahKelompok = document.getElementById('btnTambahKelompokData');
    const btnBersihkan = document.getElementById('btnBersihkanKlp');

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

    function buatItemKelompok(nama, data) {
        const div = document.createElement('div');
        div.className = 'group-input-item';
        div.innerHTML = `
            <div class="group-input-header">
                <input type="text" name="nama_kelompok[]" class="input-nama-kelompok" value="${nama}" placeholder="Nama Kelompok" required>
                <button type="button" class="btn-remove-group" title="Hapus Kelompok">Hapus</button>
            </div>
            <textarea name="data_angka[]" required placeholder="Contoh: 45, 48, 52, 55, 58, 60, 62, 65, 70, 72, 75, 80, 85, 90, 95">${data}</textarea>
        `;
        div.querySelector('.btn-remove-group').addEventListener('click', () => {
            div.remove();
            perbaruiTombolHapus();
        });
        return div;
    }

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

    if (btnBersihkan && containerKelompok) {
        btnBersihkan.addEventListener('click', () => {
            containerKelompok.querySelectorAll('textarea').forEach(ta => {
                ta.value = '';
            });
            const firstTa = containerKelompok.querySelector('textarea');
            if (firstTa) firstTa.focus();
        });
    }

    // Tombol cepat pilih pembulatan K (floor / ceil) pada kartu Banyak Kelas
    const formKelompok = document.getElementById('formStatistikKelompok');
    const selectKMode = document.getElementById('k_mode');
    const inputKManual = document.getElementById('k_manual');
    document.querySelectorAll('.btn-pilih-k').forEach(btn => {
        btn.addEventListener('click', () => {
            const modeBaru = btn.getAttribute('data-k-mode');
            if (selectKMode && modeBaru) {
                selectKMode.value = modeBaru;
            }
            if (inputKManual) {
                inputKManual.value = '';
            }
            if (formKelompok) {
                formKelompok.submit();
            }
        });
    });

    // Navigasi Tab Kelompok Data
    const semuaGambar = [];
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

            semuaGambar.forEach(fn => fn());
        });
    });

    // Visualisasi Multi-Kelompok
    if (!window.DAFTAR_DATA_KELOMPOK || !Array.isArray(window.DAFTAR_DATA_KELOMPOK)) return;

    function setupHiDPICanvas(canvas) {
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();
        const cssW = rect.width || 420;
        const cssH = rect.height || 240;
        canvas.width = Math.round(cssW * dpr);
        canvas.height = Math.round(cssH * dpr);
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        return { ctx, w: cssW, h: cssH };
    }

    function normalPDF(x, mu, sigma) {
        const z = (x - mu) / sigma;
        return Math.exp(-0.5 * z * z);
    }

    function skewedCurve(x, skew) {
        const s = Math.max(-2.0, Math.min(2.0, skew));
        const shift = -0.45 * s;
        const dx = x - shift;
        const sigmaLeft = s > 0 ? Math.max(0.55, 1 - 0.22 * s) : 1 + 0.35 * Math.abs(s);
        const sigmaRight = s > 0 ? 1 + 0.35 * s : Math.max(0.55, 1 - 0.22 * s);
        const sigma = dx < 0 ? sigmaLeft : sigmaRight;
        return Math.exp(-0.5 * Math.pow(dx / sigma, 2));
    }

    function kurtCurve(x, heightFactor, sigma, power) {
        return heightFactor * Math.exp(-0.5 * Math.pow(Math.abs(x / sigma), power));
    }

    window.DAFTAR_DATA_KELOMPOK.forEach((data, gIdx) => {
        const cHist = document.querySelector(`.canvas-histogram-kelompok[data-group="${gIdx}"]`);
        const cSkew = document.querySelector(`.canvas-skew-kelompok[data-group="${gIdx}"]`);
        const cKurt = document.querySelector(`.canvas-kurt-kelompok[data-group="${gIdx}"]`);

        let hoverBarIdx = -1;
        let showNormalSkew = true;
        let showCenterLines = true;
        let showRefKurt = true;
        let hoverSkewX = null;
        let hoverKurtX = null;

        function drawHistogram() {
            if (!cHist || cHist.offsetParent === null) return;
            const { ctx, w, h } = setupHiDPICanvas(cHist);
            const kelas = data.tabel_kelas;
            const padLeft = 46, padRight = 24, padTop = 32, padBottom = 42;
            const plotW = w - padLeft - padRight;
            const plotH = h - padTop - padBottom;
            const baseY = padTop + plotH;

            ctx.clearRect(0, 0, w, h);

            const maxF = Math.max(...kelas.map(k => k.f), 1);
            const yMax = Math.ceil(maxF * 1.2);

            ctx.font = '11px Segoe UI, sans-serif';
            const ticks = 5;
            for (let i = 0; i <= ticks; i++) {
                const val = (yMax / ticks) * i;
                const y = baseY - (val / yMax) * plotH;
                ctx.strokeStyle = i === 0 ? '#94a3b8' : '#e2e8f0';
                ctx.lineWidth = i === 0 ? 1.2 : 1;
                ctx.beginPath();
                ctx.moveTo(padLeft, y);
                ctx.lineTo(w - padRight, y);
                ctx.stroke();

                ctx.fillStyle = '#64748b';
                ctx.textAlign = 'right';
                ctx.fillText(Math.round(val), padLeft - 8, y + 4);
            }

            const barW = plotW / kelas.length;
            const points = [];

            kelas.forEach((k, idx) => {
                const barH = (k.f / yMax) * plotH;
                const x = padLeft + idx * barW;
                const y = baseY - barH;
                const isHover = idx === hoverBarIdx;

                ctx.fillStyle = isHover ? 'rgba(37, 99, 235, 0.42)' : 'rgba(59, 130, 246, 0.24)';
                ctx.strokeStyle = isHover ? '#1d4ed8' : '#2563eb';
                ctx.lineWidth = isHover ? 2 : 1.3;
                ctx.fillRect(x, y, barW, barH);
                ctx.strokeRect(x, y, barW, barH);

                ctx.fillStyle = '#1e3a8a';
                ctx.font = 'bold 11.5px Segoe UI, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(k.f, x + barW / 2, y - 6);

                ctx.fillStyle = '#334155';
                ctx.font = '11px Segoe UI, sans-serif';
                ctx.fillText(k.interval, x + barW / 2, baseY + 16);
                ctx.fillStyle = '#64748b';
                ctx.font = '10px Segoe UI, sans-serif';
                ctx.fillText(`xᵢ=${k.xi}`, x + barW / 2, baseY + 30);

                points.push({ x: x + barW / 2, y });
            });

            // Poligon Frekuensi
            ctx.save();
            ctx.strokeStyle = '#dc2626';
            ctx.lineWidth = 2.2;
            ctx.beginPath();
            points.forEach((pt, i) => {
                if (i === 0) ctx.moveTo(pt.x, pt.y);
                else ctx.lineTo(pt.x, pt.y);
            });
            ctx.stroke();

            points.forEach((pt, idx) => {
                ctx.fillStyle = idx === hoverBarIdx ? '#991b1b' : '#dc2626';
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, idx === hoverBarIdx ? 5.5 : 4, 0, Math.PI * 2);
                ctx.fill();
            });
            ctx.restore();

            if (hoverBarIdx >= 0 && hoverBarIdx < kelas.length) {
                const k = kelas[hoverBarIdx];
                const txt = `Kelas ${k.interval} | xᵢ: ${k.xi} | fᵢ: ${k.f} | Fₖ: ${k.fk} | zᵢ: ${k.zi}`;
                ctx.save();
                ctx.font = '11.5px Segoe UI, sans-serif';
                const tw = ctx.measureText(txt).width + 16;
                const centerX = padLeft + hoverBarIdx * barW + barW / 2;
                const tx = Math.min(w - padRight - tw, Math.max(padLeft, centerX - tw / 2));
                ctx.fillStyle = 'rgba(15, 23, 42, 0.88)';
                ctx.fillRect(tx, 6, tw, 22);
                ctx.fillStyle = '#fff';
                ctx.textAlign = 'left';
                ctx.fillText(txt, tx + 8, 21);
                ctx.restore();
            }
        }

        function drawSkewness() {
            if (!cSkew || cSkew.offsetParent === null) return;
            const { ctx, w, h } = setupHiDPICanvas(cSkew);
            const skewVal = data.skewness.nilai;
            const skewTipe = data.skewness.tipe;
            const padLeft = 26, padRight = 26, padTop = 30, padBottom = 34;
            const plotW = w - padLeft - padRight;
            const plotH = h - padTop - padBottom;
            const baseY = padTop + plotH;

            ctx.clearRect(0, 0, w, h);

            ctx.strokeStyle = '#cbd5e1';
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
                    const py = baseY - normalPDF(x, 0, 1.0) * (plotH * 0.82);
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
                const py = baseY - skewedCurve(x, skewVal) * (plotH * 0.85);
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
                const py = baseY - skewedCurve(x, skewVal) * (plotH * 0.85);
                if (px === 0) ctx.moveTo(padLeft + px, py);
                else ctx.lineTo(padLeft + px, py);
            }
            ctx.stroke();
            ctx.restore();

            if (showCenterLines) {
                const s = Math.max(-2.0, Math.min(2.0, skewVal));
                const lines = [
                    { x: peakX, color: '#9333ea' },
                    { x: peakX + s * (plotW * 0.045), color: '#16a34a' },
                    { x: peakX + s * (plotW * 0.09), color: '#dc2626' }
                ];
                lines.forEach(ln => {
                    const relX = -3.2 + ((ln.x - padLeft) / plotW) * 6.4;
                    const topY = baseY - skewedCurve(relX, skewVal) * (plotH * 0.85);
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
            let label = 'Kurva Simetris (Normal)';
            if (skewTipe === 'positif') label = 'Kurva Miring Positif (Skewness > 0)';
            else if (skewTipe === 'negatif') label = 'Kurva Miring Negatif (Skewness < 0)';
            ctx.fillText(label, w / 2, 18);
        }

        function drawKurtosis() {
            if (!cKurt || cKurt.offsetParent === null) return;
            const { ctx, w, h } = setupHiDPICanvas(cKurt);
            const kurtTipe = data.kurtosis.tipe;
            const padLeft = 26, padRight = 26, padTop = 30, padBottom = 34;
            const plotW = w - padLeft - padRight;
            const plotH = h - padTop - padBottom;
            const baseY = padTop + plotH;

            ctx.clearRect(0, 0, w, h);

            ctx.strokeStyle = '#cbd5e1';
            ctx.beginPath();
            ctx.moveTo(padLeft, baseY);
            ctx.lineTo(w - padRight, baseY);
            ctx.stroke();

            if (showRefKurt) {
                const refs = [
                    { color: '#dc2626', h: 0.94, s: 0.65, p: 1.5 },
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
                        const py = baseY - kurtCurve(x, ref.h, ref.s, ref.p) * plotH;
                        if (px === 0) ctx.moveTo(padLeft + px, py);
                        else ctx.lineTo(padLeft + px, py);
                    }
                    ctx.stroke();
                    ctx.restore();
                });
            }

            let dataH = 0.72, dataS = 1.0, dataP = 2.0;
            if (kurtTipe === 'leptokurtik') { dataH = 0.94; dataS = 0.65; dataP = 1.5; }
            else if (kurtTipe === 'platikurtik') { dataH = 0.48; dataS = 1.35; dataP = 3.2; }

            ctx.save();
            ctx.beginPath();
            ctx.moveTo(padLeft, baseY);
            for (let px = 0; px <= plotW; px++) {
                const x = -3.2 + (px / plotW) * 6.4;
                const py = baseY - kurtCurve(x, dataH, dataS, dataP) * plotH;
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
                const py = baseY - kurtCurve(x, dataH, dataS, dataP) * plotH;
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
            let label = 'Mesocurtic / Normal (Kurtosis = 3)';
            if (kurtTipe === 'leptokurtik') label = 'Leptocurtic / Runcing (Kurtosis > 3)';
            else if (kurtTipe === 'platikurtik') label = 'Platicurtic / Datar-Landai (Kurtosis < 3)';
            ctx.fillText(label, w / 2, 18);
        }

        if (cHist) {
            cHist.addEventListener('mousemove', e => {
                const rect = cHist.getBoundingClientRect();
                const relX = e.clientX - rect.left;
                const padLeft = 46, padRight = 24;
                const plotW = rect.width - padLeft - padRight;
                const idx = Math.floor(((relX - padLeft) / plotW) * data.tabel_kelas.length);
                hoverBarIdx = (idx >= 0 && idx < data.tabel_kelas.length) ? idx : -1;
                drawHistogram();
            });
            cHist.addEventListener('mouseleave', () => { hoverBarIdx = -1; drawHistogram(); });
        }

        function bindHover(canvas, setHover, redraw) {
            if (!canvas) return;
            canvas.addEventListener('mousemove', e => {
                setHover(e.clientX - canvas.getBoundingClientRect().left);
                redraw();
            });
            canvas.addEventListener('touchmove', e => {
                if (e.touches.length > 0) {
                    setHover(e.touches[0].clientX - canvas.getBoundingClientRect().left);
                    redraw();
                }
            }, { passive: true });
            canvas.addEventListener('mouseleave', () => { setHover(null); redraw(); });
            canvas.addEventListener('touchend', () => { setHover(null); redraw(); });
        }

        bindHover(cSkew, v => { hoverSkewX = v; }, drawSkewness);
        bindHover(cKurt, v => { hoverKurtX = v; }, drawKurtosis);

        const btnNorm = document.querySelector(`.btn-klp-normal[data-group="${gIdx}"]`);
        if (btnNorm) {
            btnNorm.addEventListener('click', () => {
                showNormalSkew = !showNormalSkew;
                btnNorm.classList.toggle('active', showNormalSkew);
                drawSkewness();
            });
        }
        const btnPusat = document.querySelector(`.btn-klp-pusat[data-group="${gIdx}"]`);
        if (btnPusat) {
            btnPusat.addEventListener('click', () => {
                showCenterLines = !showCenterLines;
                btnPusat.classList.toggle('active', showCenterLines);
                drawSkewness();
            });
        }
        const btnRefKurt = document.querySelector(`.btn-klp-refkurt[data-group="${gIdx}"]`);
        if (btnRefKurt) {
            btnRefKurt.addEventListener('click', () => {
                showRefKurt = !showRefKurt;
                btnRefKurt.classList.toggle('active', showRefKurt);
                drawKurtosis();
            });
        }

        semuaGambar.push(() => {
            drawHistogram();
            drawSkewness();
            drawKurtosis();
        });
    });

    semuaGambar.forEach(fn => fn());
    window.addEventListener('resize', () => {
        semuaGambar.forEach(fn => fn());
    });
})();
