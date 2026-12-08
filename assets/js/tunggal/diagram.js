(function () {
    if (!window.DAFTAR_HASIL_LENGKAP || !Array.isArray(window.DAFTAR_HASIL_LENGKAP)) return;

    const PALETTE = [
        '#2563eb', '#16a34a', '#d97706', '#dc2626', '#9333ea',
        '#0891b2', '#db2777', '#4f46e5', '#65a30d', '#ea580c',
        '#0d9488', '#7c3aed'
    ];

    // Simpan mode data per kelompok ('nilai' atau 'frekuensi')
    const groupMode = {};

    function setupHiDPICanvas(canvas) {
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();
        const cssW = rect.width || 420;
        const cssH = rect.height || 260;
        canvas.width = Math.round(cssW * dpr);
        canvas.height = Math.round(cssH * dpr);
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        return { ctx, w: cssW, h: cssH };
    }

    function getGroupDataset(stat, mode) {
        if (mode === 'frekuensi') {
            const dist = stat.modus.distribusi || [];
            return {
                labels: dist.map(d => 'Nilai ' + d.nilai),
                shortLabels: dist.map(d => String(d.nilai)),
                values: dist.map(d => d.frekuensi),
                refValue: null,
                refLabel: null
            };
        }
        // Default: mode 'nilai' (x1 .. xn) tanpa mencampur batang Mean agar tidak menimpa label!
        return {
            labels: stat.data_asli.map((v, i) => 'x' + (i + 1) + ' (' + v + ')'),
            shortLabels: stat.data_asli.map((_, i) => 'x' + (i + 1)),
            values: [...stat.data_asli],
            refValue: stat.mean,
            refLabel: 'x̄ = ' + stat.mean
        };
    }

    function drawBarOrLine(ctx, w, h, dataset, type) {
        const { shortLabels, values, refValue, refLabel } = dataset;
        const n = values.length;
        if (n === 0) return;

        // Beri ruang kanan ekstra bila ada label garis Mean agar tidak menabrak batang terakhir
        const padLeft = 44, padRight = 22, padTop = 30, padBottom = 40;
        const plotW = w - padLeft - padRight;
        const plotH = h - padTop - padBottom;

        let minVal = Math.min(0, ...values);
        let maxVal = Math.max(0, ...values);
        if (refValue !== null && refValue !== undefined) {
            minVal = Math.min(minVal, refValue);
            maxVal = Math.max(maxVal, refValue);
        }
        if (maxVal === minVal) {
            maxVal += 1;
            minVal -= 1;
        } else {
            const span = maxVal - minVal;
            maxVal += span * 0.18;
            if (minVal < 0) minVal -= span * 0.12;
        }

        function valToY(v) {
            return padTop + plotH - ((v - minVal) / (maxVal - minVal)) * plotH;
        }

        const zeroY = valToY(0);

        // 1. Grid horizontal tipis
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1;
        ctx.fillStyle = '#64748b';
        ctx.font = '11px Segoe UI, sans-serif';
        ctx.textAlign = 'right';
        const steps = 4;
        for (let i = 0; i <= steps; i++) {
            const v = minVal + (i / steps) * (maxVal - minVal);
            const py = valToY(v);
            ctx.beginPath();
            ctx.moveTo(padLeft, py);
            ctx.lineTo(w - padRight, py);
            ctx.stroke();
            ctx.fillText(Number(v.toFixed(1)), padLeft - 6, py + 3.5);
        }

        // 2. Garis nol (baseline)
        ctx.strokeStyle = '#94a3b8';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        ctx.moveTo(padLeft, zeroY);
        ctx.lineTo(w - padRight, zeroY);
        ctx.stroke();

        const stepX = plotW / n;

        // 3. Gambar Batang atau Garis terlebih dahulu
        if (type === 'bar') {
            const barW = Math.max(12, Math.min(44, stepX * 0.60));
            for (let i = 0; i < n; i++) {
                const v = values[i];
                const cx = padLeft + stepX * (i + 0.5);
                const x = cx - barW / 2;
                const y = valToY(v);
                const top = Math.min(y, zeroY);
                const barH = Math.max(2, Math.abs(zeroY - y));

                ctx.fillStyle = PALETTE[i % PALETTE.length];
                ctx.beginPath();
                ctx.roundRect ? ctx.roundRect(x, top, barW, barH, 4) : ctx.rect(x, top, barW, barH);
                ctx.fill();
            }
        } else if (type === 'line') {
            ctx.save();
            ctx.beginPath();
            for (let i = 0; i < n; i++) {
                const cx = padLeft + stepX * (i + 0.5);
                const cy = valToY(values[i]);
                if (i === 0) ctx.moveTo(cx, zeroY);
                ctx.lineTo(cx, cy);
                if (i === n - 1) ctx.lineTo(cx, zeroY);
            }
            ctx.closePath();
            ctx.fillStyle = 'rgba(37, 99, 235, 0.12)';
            ctx.fill();
            ctx.restore();

            ctx.strokeStyle = '#2563eb';
            ctx.lineWidth = 2.4;
            ctx.beginPath();
            for (let i = 0; i < n; i++) {
                const cx = padLeft + stepX * (i + 0.5);
                const cy = valToY(values[i]);
                if (i === 0) ctx.moveTo(cx, cy);
                else ctx.lineTo(cx, cy);
            }
            ctx.stroke();
        }

        // 4. Gambar Garis Putus-putus Merah (Mean) DI ATAS batang agar tidak tertimpa!
        if (refValue !== null && refValue !== undefined && refLabel) {
            const ry = valToY(refValue);
            ctx.save();
            // Halo putih tipis di belakang garis merah agar garis putus-putus tetap kontras di atas warna batang apa pun
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.85)';
            ctx.lineWidth = 3.6;
            ctx.beginPath();
            ctx.moveTo(padLeft, ry);
            ctx.lineTo(w - padRight, ry);
            ctx.stroke();

            ctx.setLineDash([6, 4]);
            ctx.strokeStyle = '#dc2626';
            ctx.lineWidth = 2.0;
            ctx.beginPath();
            ctx.moveTo(padLeft, ry);
            ctx.lineTo(w - padRight, ry);
            ctx.stroke();
            ctx.restore();
        }

        // 5. Gambar titik (untuk line) & angka nilai data dengan latar pill putih agar tidak pernah bertabrakan dengan garis merah
        for (let i = 0; i < n; i++) {
            const v = values[i];
            const cx = padLeft + stepX * (i + 0.5);
            const cy = valToY(v);

            if (type === 'line') {
                ctx.fillStyle = '#ffffff';
                ctx.strokeStyle = PALETTE[i % PALETTE.length];
                ctx.lineWidth = 2.5;
                ctx.beginPath();
                ctx.arc(cx, cy, 4.5, 0, Math.PI * 2);
                ctx.fill();
                ctx.stroke();
            }

            const textVal = String(Number(v.toFixed(2)));
            ctx.font = 'bold 10.5px Segoe UI, sans-serif';
            const tw = ctx.measureText(textVal).width + 6;
            const labelY = v >= 0 ? cy - 7 : cy + 14;

            // Kotak putih transparan kecil di belakang angka supaya tidak tertimpa garis merah
            ctx.fillStyle = 'rgba(255, 255, 255, 0.88)';
            ctx.fillRect(cx - tw / 2, labelY - 10, tw, 13);

            ctx.fillStyle = '#0f172a';
            ctx.textAlign = 'center';
            ctx.fillText(textVal, cx, labelY);
        }

        // 6. Label Sumbu X
        ctx.fillStyle = '#334155';
        ctx.font = '11px Segoe UI, sans-serif';
        for (let i = 0; i < n; i++) {
            const cx = padLeft + stepX * (i + 0.5);
            ctx.save();
            ctx.translate(cx, h - padBottom + 15);
            if (n > 8) {
                ctx.rotate(-0.35);
                ctx.textAlign = 'right';
            } else {
                ctx.textAlign = 'center';
            }
            ctx.fillText(shortLabels[i], 0, 0);
            ctx.restore();
        }
    }

    function drawPieChart(ctx, w, h, dataset) {
        const { labels, values } = dataset;
        const n = values.length;
        if (n === 0) return;

        const absValues = values.map(v => Math.abs(v));
        const totalAbs = absValues.reduce((acc, v) => acc + v, 0);

        const isWide = w > 520;
        const cx = isWide ? w * 0.32 : w * 0.35;
        const cy = h * 0.50;
        const radius = Math.max(45, Math.min(cx - 24, h * 0.40));

        if (totalAbs === 0) {
            ctx.fillStyle = '#94a3b8';
            ctx.font = '12px Segoe UI, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('Semua nilai = 0', w / 2, h / 2);
            return;
        }

        let startAngle = -Math.PI / 2;
        for (let i = 0; i < n; i++) {
            const sliceAngle = (absValues[i] / totalAbs) * (Math.PI * 2);
            const endAngle = startAngle + sliceAngle;
            const color = PALETTE[i % PALETTE.length];

            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, radius, startAngle, endAngle);
            ctx.closePath();
            ctx.fillStyle = color;
            ctx.fill();
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 2;
            ctx.stroke();

            const pct = (absValues[i] / totalAbs) * 100;
            if (pct >= 7) {
                const midAngle = startAngle + sliceAngle / 2;
                const tx = cx + Math.cos(midAngle) * (radius * 0.64);
                const ty = cy + Math.sin(midAngle) * (radius * 0.64);
                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 11px Segoe UI, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(pct.toFixed(1) + '%', tx, ty + 4);
            }

            startAngle = endAngle;
        }

        // Legend di sebelah kanan lingkaran
        const legX = isWide ? w * 0.58 : w * 0.62;
        let legY = 24;
        const maxRows = Math.min(n, 10);
        const rowH = Math.min(22, (h - 30) / maxRows);

        ctx.textAlign = 'left';
        ctx.font = '11.5px Segoe UI, sans-serif';
        for (let i = 0; i < maxRows; i++) {
            const color = PALETTE[i % PALETTE.length];
            const pct = ((absValues[i] / totalAbs) * 100).toFixed(1);
            ctx.fillStyle = color;
            ctx.fillRect(legX, legY - 9, 11, 11);

            ctx.fillStyle = '#1e293b';
            const text = `${labels[i]} — ${pct}%`;
            ctx.fillText(text, legX + 16, legY);
            legY += rowH;
        }
        if (n > maxRows) {
            ctx.fillStyle = '#64748b';
            ctx.fillText(`+ ${n - maxRows} data lainnya...`, legX + 16, legY);
        }
    }

    function renderSingleCanvas(canvas) {
        if (!canvas || canvas.offsetParent === null) return;
        const gIdx = Number(canvas.getAttribute('data-group'));
        const chartType = canvas.getAttribute('data-chart-type') || 'bar';
        const mode = groupMode[gIdx] || 'nilai';

        const stat = window.DAFTAR_HASIL_LENGKAP[gIdx];
        if (!stat) return;

        const { ctx, w, h } = setupHiDPICanvas(canvas);
        ctx.clearRect(0, 0, w, h);

        const dataset = getGroupDataset(stat, mode);
        if (chartType === 'pie') {
            drawPieChart(ctx, w, h, dataset);
        } else {
            drawBarOrLine(ctx, w, h, dataset, chartType);
        }
    }

    function renderAllDiagrams() {
        document.querySelectorAll('.canvas-diagram-data').forEach(canvas => {
            renderSingleCanvas(canvas);
        });
    }

    // Bind tombol Mode Data (Urutan Data vs Frekuensi Kemunculan)
    document.querySelectorAll('.btn-mode-data').forEach(btn => {
        btn.addEventListener('click', () => {
            const gIdx = Number(btn.getAttribute('data-group'));
            const mode = btn.getAttribute('data-mode');
            groupMode[gIdx] = mode;

            document.querySelectorAll(`.btn-mode-data[data-group="${gIdx}"]`).forEach(b => {
                b.classList.toggle('active', b === btn);
            });

            // Sembunyikan/tampilkan badge Mean saat mode frekuensi
            const parentCard = btn.closest('.card');
            if (parentCard) {
                parentCard.querySelectorAll('.ref-badge-mean').forEach(badge => {
                    badge.style.display = mode === 'nilai' ? 'inline-block' : 'none';
                });
            }

            document.querySelectorAll(`.canvas-diagram-data[data-group="${gIdx}"]`).forEach(canvas => {
                renderSingleCanvas(canvas);
            });
        });
    });

    // Redraw ketika tab kelompok diklik
    document.querySelectorAll('.group-tab-btn').forEach(tabBtn => {
        tabBtn.addEventListener('click', () => {
            setTimeout(renderAllDiagrams, 10);
        });
    });

    renderAllDiagrams();
    window.addEventListener('resize', renderAllDiagrams);
})();
