(function () {
    const datasetList = Array.isArray(window.KORELASI_DATASET) ? window.KORELASI_DATASET : [];
    const datasetMap = {};
    datasetList.forEach(col => {
        datasetMap[col.nama] = col.data;
    });

    const formKorelasi = document.getElementById('formKorelasi');
    const selectX = document.getElementById('kolom_x');
    const selectY = document.getElementById('kolom_y');
    const textareaX = document.getElementById('data_x');
    const textareaY = document.getElementById('data_y');
    const labelVarX = document.getElementById('labelVarX');
    const labelVarY = document.getElementById('labelVarY');
    const countBadgeX = document.getElementById('countBadgeX');
    const countBadgeY = document.getElementById('countBadgeY');
    const pairStatusHint = document.getElementById('pairStatusHint');
    const btnTukar = document.getElementById('btnTukarXY');

    function countNumbers(text) {
        if (!text) return 0;
        const tokens = text.trim().split(/[\s,;]+/).filter(Boolean);
        return tokens.filter(t => !Number.isNaN(Number(t))).length;
    }

    function updateCounts() {
        if (!textareaX || !textareaY) return;
        const nx = countNumbers(textareaX.value);
        const ny = countNumbers(textareaY.value);
        if (countBadgeX) countBadgeX.textContent = `n = ${nx}`;
        if (countBadgeY) countBadgeY.textContent = `n = ${ny}`;

        const match = nx === ny && nx >= 2;
        if (countBadgeX) {
            countBadgeX.style.borderColor = match ? '#86efac' : '#fca5a5';
            countBadgeX.style.background = match ? '#dcfce7' : '#fee2e2';
            countBadgeX.style.color = match ? '#166534' : '#991b1b';
        }
        if (countBadgeY) {
            countBadgeY.style.borderColor = match ? '#86efac' : '#fca5a5';
            countBadgeY.style.background = match ? '#dcfce7' : '#fee2e2';
            countBadgeY.style.color = match ? '#166534' : '#991b1b';
        }
        if (pairStatusHint) {
            if (nx !== ny) {
                pairStatusHint.innerHTML = `<span style="color:#b91c1c;font-weight:600;">Jumlah data belum sama (n<sub>X</sub> = ${nx}, n<sub>Y</sub> = ${ny}). Pastikan X dan Y berpasangan sama banyak.</span>`;
            } else if (nx < 2) {
                pairStatusHint.innerHTML = `<span style="color:#b91c1c;font-weight:600;">Minimal diperlukan 2 pasang data (X, Y).</span>`;
            } else {
                pairStatusHint.innerHTML = `Pasangan valid: <strong>n = ${nx} pasang data</strong>. Anda dapat mengedit angka di atas lalu klik <strong>Hitung Analisis Korelasi</strong>.`;
            }
        }
    }

    function syncDropdownOptions() {
        if (!selectX || !selectY) return;
        const valX = selectX.value;
        const valY = selectY.value;

        Array.from(selectX.options).forEach(opt => {
            const baseName = opt.value;
            const isUsedInY = baseName === valY;
            opt.disabled = isUsedInY;
            opt.textContent = isUsedInY ? `${baseName} (Dipilih sebagai Y)` : baseName;
        });

        Array.from(selectY.options).forEach(opt => {
            const baseName = opt.value;
            const isUsedInX = baseName === valX;
            opt.disabled = isUsedInX;
            opt.textContent = isUsedInX ? `${baseName} (Dipilih sebagai X)` : baseName;
        });
    }

    if (selectX && selectY) {
        syncDropdownOptions();

        selectX.addEventListener('change', () => {
            if (selectX.value === selectY.value) return;
            if (datasetMap[selectX.value] !== undefined && textareaX) {
                textareaX.value = datasetMap[selectX.value];
            }
            if (labelVarX) labelVarX.textContent = selectX.value;
            syncDropdownOptions();
            updateCounts();
            if (formKorelasi) formKorelasi.submit();
        });

        selectY.addEventListener('change', () => {
            if (selectY.value === selectX.value) return;
            if (datasetMap[selectY.value] !== undefined && textareaY) {
                textareaY.value = datasetMap[selectY.value];
            }
            if (labelVarY) labelVarY.textContent = selectY.value;
            syncDropdownOptions();
            updateCounts();
            if (formKorelasi) formKorelasi.submit();
        });
    }

    if (btnTukar && selectX && selectY) {
        btnTukar.addEventListener('click', () => {
            const oldX = selectX.value;
            const oldY = selectY.value;
            if (oldX === oldY) return;

            // Enable all options before swapping
            Array.from(selectX.options).forEach(o => { o.disabled = false; });
            Array.from(selectY.options).forEach(o => { o.disabled = false; });

            selectX.value = oldY;
            selectY.value = oldX;

            if (textareaX && textareaY) {
                const tmpData = textareaX.value;
                textareaX.value = textareaY.value;
                textareaY.value = tmpData;
            }
            if (labelVarX) labelVarX.textContent = selectX.value;
            if (labelVarY) labelVarY.textContent = selectY.value;

            syncDropdownOptions();
            updateCounts();
            if (formKorelasi) formKorelasi.submit();
        });
    }

    if (textareaX) textareaX.addEventListener('input', updateCounts);
    if (textareaY) textareaY.addEventListener('input', updateCounts);
    updateCounts();

    // ==============================================
    // Visualisasi Scatter Plot & Garis Regresi
    // ==============================================
    const dataKor = window.DATA_KORELASI;
    const canvas = document.getElementById('canvasScatterKorelasi');
    if (!dataKor || !canvas || !Array.isArray(dataKor.tabel_bantuan) || dataKor.tabel_bantuan.length === 0) {
        return;
    }

    const btnTrendline = document.getElementById('btnToggleTrendline');
    const btnResidual = document.getElementById('btnToggleResidual');
    const btnLabels = document.getElementById('btnTogglePointLabels');

    let showTrendline = true;
    let showResidual = false;
    let showPointLabels = false;
    let hoverIdx = -1;
    let screenPoints = [];

    function setupHiDPICanvas(c) {
        const dpr = window.devicePixelRatio || 1;
        const rect = c.getBoundingClientRect();
        const cssW = rect.width || 680;
        const cssH = rect.height || 360;
        c.width = Math.round(cssW * dpr);
        c.height = Math.round(cssH * dpr);
        const ctx = c.getContext('2d');
        ctx.scale(dpr, dpr);
        return { ctx, w: cssW, h: cssH };
    }

    function fmtTick(val) {
        if (Math.abs(val) < 1e-9) return '0';
        return Number.isInteger(val) ? String(val) : Number(val.toFixed(2)).toString();
    }

    function drawScatter() {
        if (canvas.offsetParent === null) return;
        const { ctx, w, h } = setupHiDPICanvas(canvas);
        ctx.clearRect(0, 0, w, h);

        const rows = dataKor.tabel_bantuan;
        const a = Number(dataKor.regresi.a_raw);
        const b = Number(dataKor.regresi.b_raw);

        const padLeft = 62;
        const padRight = 28;
        const padTop = 30;
        const padBottom = 52;
        const plotW = w - padLeft - padRight;
        const plotH = h - padTop - padBottom;

        let xMin = Math.min(...rows.map(r => r.x));
        let xMax = Math.max(...rows.map(r => r.x));
        let yMin = Math.min(...rows.map(r => r.y));
        let yMax = Math.max(...rows.map(r => r.y));

        const xSpan = (xMax - xMin) || 1;
        const ySpan = (yMax - yMin) || 1;

        xMin -= xSpan * 0.1;
        xMax += xSpan * 0.1;

        // Pastikan garis regresi di ujung [xMin, xMax] juga muat nyaman
        const yLineMinX = a + b * xMin;
        const yLineMaxX = a + b * xMax;
        yMin = Math.min(yMin, yLineMinX, yLineMaxX) - ySpan * 0.12;
        yMax = Math.max(yMax, yLineMinX, yLineMaxX) + ySpan * 0.14;

        if (yMax === yMin) {
            yMax += 1;
            yMin -= 1;
        }

        const toPxX = x => padLeft + ((x - xMin) / (xMax - xMin)) * plotW;
        const toPxY = y => padTop + plotH - ((y - yMin) / (yMax - yMin)) * plotH;

        // 1. Grid & Ticks Y
        const yTicks = 5;
        ctx.font = '11px Segoe UI, sans-serif';
        for (let i = 0; i <= yTicks; i++) {
            const val = yMin + (i / yTicks) * (yMax - yMin);
            const py = toPxY(val);
            ctx.strokeStyle = i === 0 ? '#94a3b8' : '#e2e8f0';
            ctx.lineWidth = i === 0 ? 1.2 : 1;
            ctx.beginPath();
            ctx.moveTo(padLeft, py);
            ctx.lineTo(w - padRight, py);
            ctx.stroke();

            ctx.fillStyle = '#64748b';
            ctx.textAlign = 'right';
            ctx.fillText(fmtTick(val), padLeft - 8, py + 3.5);
        }

        // 2. Grid & Ticks X
        const xTicks = 6;
        for (let i = 0; i <= xTicks; i++) {
            const val = xMin + (i / xTicks) * (xMax - xMin);
            const px = toPxX(val);
            ctx.strokeStyle = i === 0 ? '#94a3b8' : '#e2e8f0';
            ctx.lineWidth = i === 0 ? 1.2 : 1;
            ctx.beginPath();
            ctx.moveTo(px, padTop);
            ctx.lineTo(px, padTop + plotH);
            ctx.stroke();

            ctx.fillStyle = '#64748b';
            ctx.textAlign = 'center';
            ctx.fillText(fmtTick(val), px, padTop + plotH + 17);
        }

        // Border plot
        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 1;
        ctx.strokeRect(padLeft, padTop, plotW, plotH);

        // Label Sumbu X & Y
        ctx.fillStyle = '#334155';
        ctx.font = 'bold 12px Segoe UI, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(`${dataKor.nama_x} (X)`, padLeft + plotW / 2, h - 10);

        ctx.save();
        ctx.translate(16, padTop + plotH / 2);
        ctx.rotate(-Math.PI / 2);
        ctx.fillText(`${dataKor.nama_y} (Y)`, 0, 0);
        ctx.restore();

        // 3. Garis Residual (opsional)
        if (showResidual) {
            ctx.save();
            ctx.setLineDash([4, 3]);
            ctx.strokeStyle = '#f59e0b';
            ctx.lineWidth = 1.4;
            rows.forEach(r => {
                const px = toPxX(r.x);
                const pyActual = toPxY(r.y);
                const pyPred = toPxY(a + b * r.x);
                ctx.beginPath();
                ctx.moveTo(px, pyActual);
                ctx.lineTo(px, pyPred);
                ctx.stroke();
            });
            ctx.restore();
        }

        // 4. Garis Regresi Linear (Trendline)
        if (showTrendline) {
            const x1 = xMin;
            const y1 = a + b * x1;
            const x2 = xMax;
            const y2 = a + b * x2;

            ctx.save();
            ctx.beginPath();
            ctx.rect(padLeft, padTop, plotW, plotH);
            ctx.clip();

            ctx.strokeStyle = '#dc2626';
            ctx.lineWidth = 2.4;
            ctx.beginPath();
            ctx.moveTo(toPxX(x1), toPxY(y1));
            ctx.lineTo(toPxX(x2), toPxY(y2));
            ctx.stroke();
            ctx.restore();
        }

        // 5. Titik Data (Scatter Points)
        screenPoints = [];
        rows.forEach((r, idx) => {
            const px = toPxX(r.x);
            const py = toPxY(r.y);
            const isHover = idx === hoverIdx;
            screenPoints.push({ px, py, row: r, idx });

            if (isHover) {
                ctx.beginPath();
                ctx.arc(px, py, 10, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(37, 99, 235, 0.18)';
                ctx.fill();
            }

            ctx.beginPath();
            ctx.arc(px, py, isHover ? 6.5 : 5, 0, Math.PI * 2);
            ctx.fillStyle = isHover ? '#1d4ed8' : '#2563eb';
            ctx.fill();
            ctx.lineWidth = 1.8;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();

            if (showPointLabels) {
                ctx.fillStyle = '#1e293b';
                ctx.font = 'bold 10.5px Segoe UI, sans-serif';
                ctx.textAlign = 'left';
                ctx.fillText(`#${r.no}`, px + 7, py - 5);
            }
        });

        // 6. Kotak Label Persamaan Regresi & r² di area grafik
        const eqText = `${dataKor.regresi.persamaan}`;
        const r2Text = `r² = ${dataKor.determinasi.r2_str} (${dataKor.determinasi.persen_model}%) | r = ${dataKor.korelasi.r_str}`;
        ctx.font = 'bold 12px Segoe UI, sans-serif';
        const w1 = ctx.measureText(eqText).width;
        ctx.font = '11.5px Segoe UI, sans-serif';
        const w2 = ctx.measureText(r2Text).width;
        const boxW = Math.max(w1, w2) + 22;
        const boxH = 44;

        // Pilih posisi kiri atas atau kanan atas tergantung kemiringan b agar minim tabrakan
        const boxX = (b >= 0) ? (padLeft + 12) : (w - padRight - boxW - 12);
        const boxY = padTop + 10;

        ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
        ctx.strokeStyle = '#bfdbfe';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(boxX, boxY, boxW, boxH, 8);
        } else {
            ctx.rect(boxX, boxY, boxW, boxH);
        }
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#b91c1c';
        ctx.font = 'bold 12px Consolas, monospace';
        ctx.textAlign = 'left';
        ctx.fillText(eqText, boxX + 11, boxY + 17);

        ctx.fillStyle = '#1e3a8a';
        ctx.font = '600 11.5px Segoe UI, sans-serif';
        ctx.fillText(r2Text, boxX + 11, boxY + 34);

        // 7. Tooltip Hover Titik
        if (hoverIdx >= 0 && screenPoints[hoverIdx]) {
            const pt = screenPoints[hoverIdx];
            const row = pt.row;
            const lines = [
                `Titik #${row.no}`,
                `X (${dataKor.nama_x}): ${row.x}`,
                `Y (${dataKor.nama_y}): ${row.y}`,
                `Ŷ (Prediksi): ${row.y_hat_str}`
            ];

            ctx.font = '12px Segoe UI, sans-serif';
            const maxLineW = Math.max(...lines.map(l => ctx.measureText(l).width));
            const ttW = maxLineW + 22;
            const ttH = lines.length * 18 + 14;

            let ttX = pt.px + 14;
            if (ttX + ttW > w - 10) ttX = pt.px - ttW - 14;
            let ttY = pt.py - ttH / 2;
            if (ttY < 8) ttY = 8;
            if (ttY + ttH > h - 8) ttY = h - ttH - 8;

            ctx.fillStyle = 'rgba(15, 23, 42, 0.93)';
            ctx.beginPath();
            if (ctx.roundRect) {
                ctx.roundRect(ttX, ttY, ttW, ttH, 8);
            } else {
                ctx.rect(ttX, ttY, ttW, ttH);
            }
            ctx.fill();

            lines.forEach((line, i) => {
                ctx.fillStyle = i === 0 ? '#93c5fd' : '#f8fafc';
                ctx.font = i === 0 ? 'bold 12px Segoe UI, sans-serif' : '12px Segoe UI, sans-serif';
                ctx.textAlign = 'left';
                ctx.fillText(line, ttX + 11, ttY + 19 + i * 18);
            });
        }
    }

    function updateHover(clientX, clientY) {
        const rect = canvas.getBoundingClientRect();
        const mx = clientX - rect.left;
        const my = clientY - rect.top;

        let closest = -1;
        let minDist = 18;
        screenPoints.forEach((pt, idx) => {
            const d = Math.hypot(pt.px - mx, pt.py - my);
            if (d < minDist) {
                minDist = d;
                closest = idx;
            }
        });

        if (closest !== hoverIdx) {
            hoverIdx = closest;
            canvas.style.cursor = hoverIdx >= 0 ? 'pointer' : 'crosshair';
            drawScatter();
        }
    }

    canvas.addEventListener('mousemove', e => updateHover(e.clientX, e.clientY));
    canvas.addEventListener('mouseleave', () => {
        if (hoverIdx !== -1) {
            hoverIdx = -1;
            drawScatter();
        }
    });
    canvas.addEventListener('touchstart', e => {
        if (e.touches && e.touches[0]) {
            updateHover(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });

    if (btnTrendline) {
        btnTrendline.addEventListener('click', () => {
            showTrendline = !showTrendline;
            btnTrendline.classList.toggle('active', showTrendline);
            drawScatter();
        });
    }
    if (btnResidual) {
        btnResidual.addEventListener('click', () => {
            showResidual = !showResidual;
            btnResidual.classList.toggle('active', showResidual);
            drawScatter();
        });
    }
    if (btnLabels) {
        btnLabels.addEventListener('click', () => {
            showPointLabels = !showPointLabels;
            btnLabels.classList.toggle('active', showPointLabels);
            drawScatter();
        });
    }

    window.addEventListener('resize', drawScatter);
    drawScatter();
})();
