(function () {
    const datasetList = Array.isArray(window.REGRESI_DATASET) ? window.REGRESI_DATASET : [];
    const datasetMap = {};
    datasetList.forEach(col => {
        datasetMap[col.nama] = col.data;
    });

    const formRegresi = document.getElementById('formRegresi');
    const selectX = document.getElementById('regresi_kolom_x');
    const selectY = document.getElementById('regresi_kolom_y');
    const textareaX = document.getElementById('reg_data_x');
    const textareaY = document.getElementById('reg_data_y');
    const labelVarX = document.getElementById('regLabelVarX');
    const labelVarY = document.getElementById('regLabelVarY');
    const countBadgeX = document.getElementById('regCountBadgeX');
    const countBadgeY = document.getElementById('regCountBadgeY');
    const pairStatusHint = document.getElementById('regPairStatusHint');
    const btnTukar = document.getElementById('btnRegresiTukarXY');

    function fmt4(val) {
        let v = Number(val);
        if (!Number.isFinite(v)) return '0.0000';
        if (Math.abs(v) < 1e-12) v = 0;
        return v.toFixed(4);
    }

    function fmtTick(val) {
        if (Math.abs(val) < 1e-9) return '0';
        return Number.isInteger(val) ? String(val) : Number(val.toFixed(2)).toString();
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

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
                pairStatusHint.innerHTML = `Pasangan valid: <strong>n = ${nx} pasang data</strong>. Anda dapat mengedit angka di atas lalu klik <strong>Hitung Analisis Regresi</strong>.`;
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
            if (formRegresi) formRegresi.submit();
        });

        selectY.addEventListener('change', () => {
            if (selectY.value === selectX.value) return;
            if (datasetMap[selectY.value] !== undefined && textareaY) {
                textareaY.value = datasetMap[selectY.value];
            }
            if (labelVarY) labelVarY.textContent = selectY.value;
            syncDropdownOptions();
            updateCounts();
            if (formRegresi) formRegresi.submit();
        });
    }

    if (btnTukar && selectX && selectY) {
        btnTukar.addEventListener('click', () => {
            const oldX = selectX.value;
            const oldY = selectY.value;
            if (oldX === oldY) return;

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
            if (formRegresi) formRegresi.submit();
        });
    }

    if (formRegresi) {
        formRegresi.addEventListener('submit', e => {
            if (selectX && selectY && selectX.value === selectY.value) {
                e.preventDefault();
                alert('Variabel Bebas (X) dan Variabel Terikat (Y) tidak boleh menggunakan kolom yang sama.');
            }
        });
    }

    if (textareaX) textareaX.addEventListener('input', updateCounts);
    if (textareaY) textareaY.addEventListener('input', updateCounts);
    updateCounts();

    // ==============================================
    // Bagian Hasil Regresi, Simulasi 5 Titik, Ramalan & Grafik
    // ==============================================
    const dataReg = window.DATA_REGRESI;
    if (!dataReg || !Array.isArray(dataReg.tabel_bantuan) || dataReg.tabel_bantuan.length === 0) {
        return;
    }

    const aRaw = Number(dataReg.regresi.a_raw);
    const bRaw = Number(dataReg.regresi.b_raw);
    const xMinData = Number(dataReg.rentang.x_min_raw);
    const xMaxData = Number(dataReg.rentang.x_max_raw);

    // State untuk Titik Uji (dinamis) dan Titik Ramalan
    let testPoints = (dataReg.titik_uji || []).map(tp => ({
        no: tp.no,
        x: Number(tp.x_raw),
        y_hat: Number(tp.y_hat_raw)
    }));
    let forecastPoint = null; // { x, y_hat, isExtrapolation }

    // 1. Interaksi Tabel Titik Uji Dinamis
    const tbodyTitikUji = document.getElementById('tbodyTitikUji');
    const tpDynamicTitle = document.getElementById('tpDynamicTitle');
    const tpCountBadge = document.getElementById('tpCountBadge');
    const tpToggleCount = document.getElementById('tpToggleCount');
    const inputJumlahTP = document.getElementById('inputJumlahTitikUji');
    const selectSumberTP = document.getElementById('selectSumberTitikUji');
    const btnPreset5Titik = document.getElementById('btnPreset5Titik');
    const btnIsiSemuaData = document.getElementById('btnIsiSemuaData');
    const btnTambahTP = document.getElementById('btnTambahTitikUji');
    const btnRegTPLabels = document.getElementById('btnRegToggleTPLabels');

    const maxAllowedTP = Math.max(50, dataReg.tabel_bantuan.length);
    let showTPLabels = testPoints.length <= 7;
    if (btnRegTPLabels) {
        btnRegTPLabels.classList.toggle('active', showTPLabels);
    }

    function autoSyncTPLabelToggle() {
        const activeCount = testPoints.filter(tp => tp && Number.isFinite(tp.x)).length;
        showTPLabels = activeCount <= 7;
        if (btnRegTPLabels) {
            btnRegTPLabels.classList.toggle('active', showTPLabels);
        }
    }

    function syncTPCountBadges(skipInputSync) {
        const activeCount = testPoints.filter(tp => tp && Number.isFinite(tp.x)).length;
        const totalRows = testPoints.length;
        if (tpDynamicTitle) {
            tpDynamicTitle.textContent = `Tabel ${totalRows} Titik Uji`;
        }
        if (tpCountBadge) {
            tpCountBadge.textContent = `${totalRows} Titik`;
        }
        if (tpToggleCount) {
            tpToggleCount.textContent = String(activeCount);
        }
        if (!skipInputSync && inputJumlahTP) {
            inputJumlahTP.value = String(totalRows);
        }
    }

    function generateTestPoints(count, source) {
        const nData = dataReg.tabel_bantuan.length;
        const targetCount = Math.max(2, Math.min(maxAllowedTP, count));
        const xValues = [];

        if (source === 'asli') {
            const sortedX = dataReg.tabel_bantuan.map(r => Number(r.x_raw)).sort((a, b) => a - b);
            if (targetCount === sortedX.length) {
                xValues.push(...sortedX);
            } else if (targetCount < sortedX.length) {
                for (let i = 0; i < targetCount; i++) {
                    const idx = Math.round((i * (sortedX.length - 1)) / (targetCount - 1));
                    xValues.push(sortedX[idx]);
                }
            } else {
                xValues.push(...sortedX);
                const extra = targetCount - sortedX.length;
                for (let j = 1; j <= extra; j++) {
                    xValues.push(xMinData + (j / (extra + 1)) * (xMaxData - xMinData));
                }
                xValues.sort((a, b) => a - b);
            }
        } else {
            const step = (xMaxData - xMinData) / (targetCount - 1);
            for (let i = 0; i < targetCount; i++) {
                xValues.push(xMinData + i * step);
            }
        }

        return xValues.map((xv, i) => ({
            no: i + 1,
            x: xv,
            y_hat: aRaw + bRaw * xv
        }));
    }

    function updateTestPointRow(idx, xVal) {
        const row = tbodyTitikUji ? tbodyTitikUji.querySelector(`tr[data-tp-row="${idx}"]`) : null;
        if (!row) return;
        const substCell = row.querySelector('.tp-subst');
        const yhatCell = row.querySelector('.tp-yhat');
        const coordCell = row.querySelector('.tp-coord');
        const statusCell = row.querySelector('.tp-status');

        if (!Number.isFinite(xVal)) {
            testPoints[idx] = null;
            if (substCell) substCell.textContent = '—';
            if (yhatCell) yhatCell.textContent = '—';
            if (coordCell) coordCell.textContent = '—';
            if (statusCell) statusCell.innerHTML = '<span class="z-pill z-zero" style="font-size:11px;">—</span>';
            syncTPCountBadges(true);
            return;
        }

        const yHat = aRaw + bRaw * xVal;
        testPoints[idx] = { no: idx + 1, x: xVal, y_hat: yHat };

        const tanda = bRaw >= 0 ? '+' : '−';
        const xStr = fmt4(xVal);
        const yHatStr = fmt4(yHat);
        const isInterp = xVal >= xMinData && xVal <= xMaxData;

        if (substCell) {
            substCell.textContent = `${dataReg.regresi.a_str} ${tanda} ${dataReg.regresi.b_abs_str}(${xStr})`;
        }
        if (yhatCell) yhatCell.textContent = yHatStr;
        if (coordCell) coordCell.textContent = `(${xStr} ; ${yHatStr})`;
        if (statusCell) {
            statusCell.innerHTML = `<span class="z-pill ${isInterp ? 'z-pos' : 'ramalan-badge-ekstra'}" style="font-size:11px;">${isInterp ? 'Interpolasi' : 'Ekstrapolasi'}</span>`;
        }
        syncTPCountBadges(true);
    }

    function renderTestPointsTable(focusLastInput, skipInputSync) {
        if (!tbodyTitikUji) return;
        const tanda = bRaw >= 0 ? '+' : '−';
        const disableDel = testPoints.length <= 2;

        tbodyTitikUji.innerHTML = testPoints.map((tp, idx) => {
            const no = idx + 1;
            const hasVal = tp && Number.isFinite(tp.x);
            const xVal = hasVal ? tp.x : NaN;
            const yHat = hasVal ? (aRaw + bRaw * xVal) : NaN;
            if (hasVal) {
                testPoints[idx] = { no, x: xVal, y_hat: yHat };
            }
            const xStr = hasVal ? fmt4(xVal) : '';
            const yHatStr = hasVal ? fmt4(yHat) : '—';
            const substText = hasVal ? `${dataReg.regresi.a_str} ${tanda} ${dataReg.regresi.b_abs_str}(${xStr})` : '—';
            const coordText = hasVal ? `(${xStr} ; ${yHatStr})` : '—';
            const isInterp = hasVal && xVal >= xMinData && xVal <= xMaxData;
            const statusHtml = hasVal
                ? `<span class="z-pill ${isInterp ? 'z-pos' : 'ramalan-badge-ekstra'}" style="font-size:11px;">${isInterp ? 'Interpolasi' : 'Ekstrapolasi'}</span>`
                : `<span class="z-pill z-zero" style="font-size:11px;">—</span>`;

            return `
                <tr data-tp-row="${idx}">
                    <td><strong>P${no}</strong></td>
                    <td>
                        <input type="number" step="any" class="input-tp-x" data-tp-idx="${idx}" value="${xStr}" aria-label="Nilai X Titik Uji ${no}">
                    </td>
                    <td class="tp-subst" style="font-family:Consolas,monospace;font-size:11.5px;">${substText}</td>
                    <td class="tp-yhat" style="color:#1d4ed8;font-weight:700;">${yHatStr}</td>
                    <td class="tp-coord" style="font-family:Consolas,monospace;font-size:11.5px;">${coordText}</td>
                    <td class="tp-status">${statusHtml}</td>
                    <td>
                        <button type="button" class="btn-tp-del" data-tp-del="${idx}" title="Hapus Titik Uji P${no}" ${disableDel ? 'disabled' : ''} aria-label="Hapus Titik Uji P${no}">&times;</button>
                    </td>
                </tr>
            `;
        }).join('');

        bindTestPointRowEvents();
        syncTPCountBadges(skipInputSync);
        drawMainScatter();

        if (focusLastInput) {
            const inputs = tbodyTitikUji.querySelectorAll('.input-tp-x');
            const lastInp = inputs[inputs.length - 1];
            if (lastInp) {
                lastInp.focus();
                lastInp.select();
            }
        }
    }

    function bindTestPointRowEvents() {
        if (!tbodyTitikUji) return;
        tbodyTitikUji.querySelectorAll('.input-tp-x').forEach(inp => {
            const handleTPChange = () => {
                const idx = Number(inp.dataset.tpIdx);
                const rawStr = inp.value.trim();
                if (rawStr === '' || Number.isNaN(Number(rawStr))) {
                    updateTestPointRow(idx, NaN);
                } else {
                    updateTestPointRow(idx, Number(rawStr));
                }
                drawMainScatter();
            };
            inp.addEventListener('input', handleTPChange);
            inp.addEventListener('change', handleTPChange);
        });

        tbodyTitikUji.querySelectorAll('.btn-tp-del').forEach(btn => {
            btn.addEventListener('click', () => {
                if (testPoints.length <= 2) return;
                const idx = Number(btn.dataset.tpDel);
                if (!Number.isInteger(idx) || idx < 0 || idx >= testPoints.length) return;
                testPoints.splice(idx, 1);
                autoSyncTPLabelToggle();
                renderTestPointsTable(false, false);
            });
        });
    }

    bindTestPointRowEvents();
    syncTPCountBadges(false);

    if (inputJumlahTP) {
        inputJumlahTP.addEventListener('input', () => {
            const raw = inputJumlahTP.value.trim();
            if (raw === '') return;
            const num = parseInt(raw, 10);
            if (!Number.isInteger(num) || num < 2 || num > maxAllowedTP) return;
            const src = selectSumberTP ? selectSumberTP.value : 'merata';
            testPoints = generateTestPoints(num, src);
            autoSyncTPLabelToggle();
            renderTestPointsTable(false, true);
        });

        inputJumlahTP.addEventListener('change', () => {
            let num = parseInt(inputJumlahTP.value.trim(), 10);
            if (!Number.isInteger(num) || num < 2) num = 2;
            if (num > maxAllowedTP) num = maxAllowedTP;
            inputJumlahTP.value = String(num);
            const src = selectSumberTP ? selectSumberTP.value : 'merata';
            testPoints = generateTestPoints(num, src);
            autoSyncTPLabelToggle();
            renderTestPointsTable(false, false);
        });
    }

    if (selectSumberTP) {
        selectSumberTP.addEventListener('change', () => {
            const curCount = Math.max(2, testPoints.length);
            testPoints = generateTestPoints(curCount, selectSumberTP.value);
            autoSyncTPLabelToggle();
            renderTestPointsTable(false, false);
        });
    }

    if (btnPreset5Titik) {
        btnPreset5Titik.addEventListener('click', () => {
            if (selectSumberTP) selectSumberTP.value = 'merata';
            testPoints = generateTestPoints(5, 'merata');
            autoSyncTPLabelToggle();
            renderTestPointsTable(false, false);
        });
    }

    if (btnIsiSemuaData) {
        btnIsiSemuaData.addEventListener('click', () => {
            if (selectSumberTP) selectSumberTP.value = 'asli';
            testPoints = dataReg.tabel_bantuan.map((r, idx) => {
                const xVal = Number(r.x_raw);
                return {
                    no: idx + 1,
                    x: xVal,
                    y_hat: aRaw + bRaw * xVal
                };
            });
            autoSyncTPLabelToggle();
            renderTestPointsTable(false, false);
        });
    }

    if (btnTambahTP) {
        btnTambahTP.addEventListener('click', () => {
            if (testPoints.length >= maxAllowedTP) return;
            const xDefault = Number(dataReg.mean.x_bar_raw);
            testPoints.push({
                no: testPoints.length + 1,
                x: xDefault,
                y_hat: aRaw + bRaw * xDefault
            });
            autoSyncTPLabelToggle();
            renderTestPointsTable(true, false);
        });
    }

    // 2. Kalkulator Ramalan Interaktif
    const inputRamalan = document.getElementById('inputRamalanX');
    const btnHapusRamalan = document.getElementById('btnHapusRamalan');
    const ramalanResultBox = document.getElementById('ramalanResultBox');
    const quickChips = document.querySelectorAll('.btn-chip-ramalan');

    function updateForecast() {
        if (!inputRamalan || !ramalanResultBox) return;
        const valStr = inputRamalan.value.trim();

        if (valStr === '' || Number.isNaN(Number(valStr))) {
            forecastPoint = null;
            ramalanResultBox.innerHTML = `<div class="hint">Masukkan nilai X di atas untuk melihat hasil ramalan Ŷ = ${dataReg.regresi.persamaan} dan status Interpolasi/Ekstrapolasi.</div>`;
            drawMainScatter();
            return;
        }

        const xVal = Number(valStr);
        const yHat = aRaw + bRaw * xVal;
        const isInterpolation = xVal >= xMinData && xVal <= xMaxData;
        const isExtrapolation = !isInterpolation;

        forecastPoint = {
            x: xVal,
            y_hat: yHat,
            isExtrapolation
        };

        const tanda = bRaw >= 0 ? '+' : '−';
        const namaXSafe = escapeHtml(dataReg.nama_x);
        const namaYSafe = escapeHtml(dataReg.nama_y);
        const xDisplay = escapeHtml(valStr);
        const yHatStr = fmt4(yHat);
        const statusBadge = isInterpolation
            ? `<span class="z-pill z-pos">Interpolasi</span>`
            : `<span class="z-pill ramalan-badge-ekstra">Ekstrapolasi</span>`;

        const extraNote = isExtrapolation
            ? `<div class="ramalan-ekstra-note"><strong>Catatan Ekstrapolasi:</strong> Nilai X = ${fmt4(xVal)} berada di luar daerah pengamatan [${dataReg.rentang.x_min}, ${dataReg.rentang.x_max}]. Hasil ramalan harus ditafsirkan dengan hati-hati karena hubungan linear belum tentu berlaku di luar rentang data.</div>`
            : `<div class="hint" style="margin-top:6px;">Nilai X = ${fmt4(xVal)} berada di dalam rentang pengamatan [${dataReg.rentang.x_min}, ${dataReg.rentang.x_max}].</div>`;

        ramalanResultBox.innerHTML = `
            <div class="ramalan-result-top">
                <div>
                    <div class="hint">Taksiran ${namaYSafe} (Ŷ) untuk X = ${fmt4(xVal)}:</div>
                    <div class="nilai-utama" style="color:#6d28d9;">Ŷ = ${yHatStr}</div>
                </div>
                <div>${statusBadge}</div>
            </div>
            <div class="sub-nilai subst-block" style="margin-top:6px;">
                Substitusi: Ŷ = ${dataReg.regresi.a_str} ${tanda} ${dataReg.regresi.b_abs_str}(${fmt4(xVal)}) = <strong>${yHatStr}</strong>
            </div>
            <div class="ramalan-interp-box">
                <strong>Interpretasi Ramalan:</strong> Jika <strong>${namaXSafe}</strong> bernilai <strong>${xDisplay}</strong>, maka rata-rata <strong>${namaYSafe}</strong> diperkirakan sebesar <strong>${yHatStr}</strong>.
            </div>
            ${extraNote}
        `;

        drawMainScatter();
    }

    if (inputRamalan) {
        inputRamalan.addEventListener('input', updateForecast);
        inputRamalan.addEventListener('change', updateForecast);
    }
    if (btnHapusRamalan) {
        btnHapusRamalan.addEventListener('click', () => {
            if (inputRamalan) inputRamalan.value = '';
            updateForecast();
        });
    }
    quickChips.forEach(chip => {
        chip.addEventListener('click', () => {
            if (inputRamalan) {
                inputRamalan.value = chip.dataset.val;
                updateForecast();
            }
        });
    });

    // 3. Accordion & Live Controls untuk Inferensi (CI & Uji-t)
    const btnToggleInferensi = document.getElementById('btnToggleInferensi');
    const panelInferensiBody = document.getElementById('panelInferensiBody');
    if (btnToggleInferensi && panelInferensiBody) {
        btnToggleInferensi.addEventListener('click', () => {
            const isHidden = panelInferensiBody.style.display === 'none';
            panelInferensiBody.style.display = isHidden ? '' : 'none';
            btnToggleInferensi.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
            btnToggleInferensi.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    }

    const selectAlpha = document.getElementById('selectAlphaKonfidensi');
    const inputTheta20 = document.getElementById('inputTheta20');
    const hiddenAlpha = document.getElementById('hiddenAlphaKonfidensi');
    const hiddenTheta20 = document.getElementById('hiddenTheta20');

    function updateInferensiLive() {
        if (!dataReg.inferensi || !dataReg.inferensi.tersedia) return;
        const inf = dataReg.inferensi;
        const alphaKey = selectAlpha ? selectAlpha.value : inf.alpha_aktif;
        const ci = inf.opsi_konfidensi[alphaKey] || inf.opsi_konfidensi['0.95'];
        if (hiddenAlpha) hiddenAlpha.value = alphaKey;

        // Update Confidence Interval UI
        const ciPersenLabel = document.getElementById('ciPersenLabel');
        const ciTTabel = document.getElementById('ciTTabel');
        const ciTheta1Subst = document.getElementById('ciTheta1Subst');
        const ciTheta2Subst = document.getElementById('ciTheta2Subst');

        if (ciPersenLabel) ciPersenLabel.textContent = `${ci.persen}%`;
        if (ciTTabel) ciTTabel.textContent = ci.t_tabel_str;
        if (ciTheta1Subst) {
            ciTheta1Subst.innerHTML = `${dataReg.regresi.a_str} &minus; (${ci.t_tabel_str} &times; ${inf.s_a_str}) &lt; &theta;₁ &lt; ${dataReg.regresi.a_str} + (${ci.t_tabel_str} &times; ${inf.s_a_str})<br>`
                + `<span class="ci-result-pill">${ci.ci_a_low_str} &lt; &theta;₁ &lt; ${ci.ci_a_high_str}</span>`;
        }
        if (ciTheta2Subst) {
            ciTheta2Subst.innerHTML = `${dataReg.regresi.b_str} &minus; (${ci.t_tabel_str} &times; ${inf.s_b_str}) &lt; &theta;₂ &lt; ${dataReg.regresi.b_str} + (${ci.t_tabel_str} &times; ${inf.s_b_str})<br>`
                + `<span class="ci-result-pill">${ci.ci_b_low_str} &lt; &theta;₂ &lt; ${ci.ci_b_high_str}</span>`;
        }

        // Update Uji-t UI
        const theta20Str = inputTheta20 ? inputTheta20.value.trim() : '0';
        const theta20Val = (theta20Str !== '' && !Number.isNaN(Number(theta20Str))) ? Number(theta20Str) : 0;
        if (hiddenTheta20) hiddenTheta20.value = String(theta20Val);

        const ujiTheta20Label = document.getElementById('ujiTheta20Label');
        const ujiTheta20AltLabel = document.getElementById('ujiTheta20AltLabel');
        const ujiTSubst = document.getElementById('ujiTSubst');
        const ujiTDecisionBox = document.getElementById('ujiTDecisionBox');

        if (ujiTheta20Label) ujiTheta20Label.textContent = String(theta20Val);
        if (ujiTheta20AltLabel) ujiTheta20AltLabel.textContent = String(theta20Val);

        const sbRaw = Number(inf.s_b_raw);
        const tTabelRaw = Number(ci.t_tabel_raw);

        let tolak = false;
        let tHitStr = '∞';
        let absTHitStr = '∞';

        if (sbRaw > 1e-12) {
            const tHit = (bRaw - theta20Val) / sbRaw;
            const absTHit = Math.abs(tHit);
            tolak = absTHit > tTabelRaw;
            tHitStr = fmt4(tHit);
            absTHitStr = fmt4(absTHit);
        } else {
            tolak = Math.abs(bRaw - theta20Val) > 1e-12;
        }

        if (ujiTSubst) {
            const cmpSymbol = tolak ? '&gt;' : '&le;';
            ujiTSubst.innerHTML = `t<sub>hitung</sub> = (b &minus; &theta;₂₀) / s<sub>b</sub> = (${dataReg.regresi.b_str} &minus; ${theta20Val}) / ${inf.s_b_str} = <strong>${tHitStr}</strong><br>`
                + `Pembandingan: |t<sub>hitung</sub>| = <strong>${absTHitStr}</strong> ${cmpSymbol} t<sub>tabel</sub> = <strong>${ci.t_tabel_str}</strong> (dk = ${inf.df})`;
        }

        if (ujiTDecisionBox) {
            ujiTDecisionBox.className = `uji-t-decision ${tolak ? 'decision-reject' : 'decision-fail'}`;
            const msg = tolak
                ? `Tolak H₀ (Variabel ${dataReg.nama_x} berpengaruh signifikan secara linear terhadap ${dataReg.nama_y})`
                : `Gagal Tolak H₀ (Tidak cukup bukti pengaruh linear yang signifikan)`;
            ujiTDecisionBox.innerHTML = `<strong>Keputusan:</strong> ${msg}`;
        }
    }

    if (selectAlpha) selectAlpha.addEventListener('change', updateInferensiLive);
    if (inputTheta20) inputTheta20.addEventListener('input', updateInferensiLive);

    // ==============================================
    // 4. Visualisasi Grafik 1 (Scatter & Garis Regresi) & Grafik 2 (Residual)
    // ==============================================
    function setupHiDPICanvas(c, defaultH) {
        const dpr = window.devicePixelRatio || 1;
        const rect = c.getBoundingClientRect();
        const cssW = rect.width || 680;
        const cssH = rect.height || defaultH;
        c.width = Math.round(cssW * dpr);
        c.height = Math.round(cssH * dpr);
        const ctx = c.getContext('2d');
        ctx.scale(dpr, dpr);
        return { ctx, w: cssW, h: cssH };
    }

    const canvasMain = document.getElementById('canvasRegresiUtama');
    const btnRegLine = document.getElementById('btnRegToggleLine');
    const btnRegTP = document.getElementById('btnRegToggleTestPoints');
    const btnRegResidual = document.getElementById('btnRegToggleResidual');
    const btnRegLabels = document.getElementById('btnRegToggleLabels');

    let showRegLine = true;
    let showTestPoints = true;
    let showResidualLines = false;
    let showPointLabels = false;
    let hoverMainItem = null;
    let hitTargetsMain = [];

    function drawMainScatter() {
        if (!canvasMain || canvasMain.offsetParent === null) return;
        const { ctx, w, h } = setupHiDPICanvas(canvasMain, 360);
        ctx.clearRect(0, 0, w, h);

        const rows = dataReg.tabel_bantuan;
        const padLeft = 62;
        const padRight = 28;
        const padTop = 30;
        const padBottom = 52;
        const plotW = w - padLeft - padRight;
        const plotH = h - padTop - padBottom;

        const allX = rows.map(r => Number(r.x_raw));
        const allY = rows.map(r => Number(r.y_raw));

        if (showTestPoints) {
            testPoints.forEach(tp => {
                if (tp && Number.isFinite(tp.x) && Number.isFinite(tp.y_hat)) {
                    allX.push(tp.x);
                    allY.push(tp.y_hat);
                }
            });
        }
        if (forecastPoint && Number.isFinite(forecastPoint.x)) {
            allX.push(forecastPoint.x);
            allY.push(forecastPoint.y_hat);
        }

        let xMin = Math.min(...allX);
        let xMax = Math.max(...allX);
        let yMin = Math.min(...allY);
        let yMax = Math.max(...allY);

        const xSpan = (xMax - xMin) || 1;
        const ySpan = (yMax - yMin) || 1;

        xMin -= xSpan * 0.1;
        xMax += xSpan * 0.1;

        const yAtXMinData = aRaw + bRaw * xMinData;
        const yAtXMaxData = aRaw + bRaw * xMaxData;
        yMin = Math.min(yMin, yAtXMinData, yAtXMaxData) - ySpan * 0.12;
        yMax = Math.max(yMax, yAtXMinData, yAtXMaxData) + ySpan * 0.14;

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

        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 1;
        ctx.strokeRect(padLeft, padTop, plotW, plotH);

        // Label Sumbu
        ctx.fillStyle = '#334155';
        ctx.font = 'bold 12px Segoe UI, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(`${dataReg.nama_x} (X)`, padLeft + plotW / 2, h - 10);

        ctx.save();
        ctx.translate(16, padTop + plotH / 2);
        ctx.rotate(-Math.PI / 2);
        ctx.fillText(`${dataReg.nama_y} (Y)`, 0, 0);
        ctx.restore();

        // 3. Garis Residual (opsional)
        if (showResidualLines) {
            ctx.save();
            ctx.setLineDash([4, 3]);
            ctx.strokeStyle = '#f59e0b';
            ctx.lineWidth = 1.4;
            rows.forEach(r => {
                const px = toPxX(r.x_raw);
                const pyActual = toPxY(r.y_raw);
                const pyPred = toPxY(r.y_hat_raw);
                ctx.beginPath();
                ctx.moveTo(px, pyActual);
                ctx.lineTo(px, pyPred);
                ctx.stroke();
            });
            ctx.restore();
        }

        // 4. Garis Lurus Regresi membentang dari X_min ke X_max
        if (showRegLine) {
            ctx.save();
            ctx.beginPath();
            ctx.rect(padLeft, padTop, plotW, plotH);
            ctx.clip();

            ctx.strokeStyle = '#dc2626';
            ctx.lineWidth = 2.6;
            ctx.beginPath();
            ctx.moveTo(toPxX(xMinData), toPxY(yAtXMinData));
            ctx.lineTo(toPxX(xMaxData), toPxY(yAtXMaxData));
            ctx.stroke();

            // Jika ada titik uji yang berada di luar [xMinData, xMaxData] (Ekstrapolasi), perpanjang garis putus-putus
            if (showTestPoints) {
                const validTPXs = testPoints
                    .filter(tp => tp && Number.isFinite(tp.x) && Number.isFinite(tp.y_hat))
                    .map(tp => tp.x);
                if (validTPXs.length > 0) {
                    const minTPX = Math.min(...validTPXs);
                    const maxTPX = Math.max(...validTPXs);
                    if (minTPX < xMinData) {
                        ctx.save();
                        ctx.setLineDash([6, 4]);
                        ctx.strokeStyle = '#dc2626';
                        ctx.lineWidth = 2.0;
                        ctx.beginPath();
                        ctx.moveTo(toPxX(xMinData), toPxY(yAtXMinData));
                        ctx.lineTo(toPxX(minTPX), toPxY(aRaw + bRaw * minTPX));
                        ctx.stroke();
                        ctx.restore();
                    }
                    if (maxTPX > xMaxData) {
                        ctx.save();
                        ctx.setLineDash([6, 4]);
                        ctx.strokeStyle = '#dc2626';
                        ctx.lineWidth = 2.0;
                        ctx.beginPath();
                        ctx.moveTo(toPxX(xMaxData), toPxY(yAtXMaxData));
                        ctx.lineTo(toPxX(maxTPX), toPxY(aRaw + bRaw * maxTPX));
                        ctx.stroke();
                        ctx.restore();
                    }
                }
            }

            // Jika titik ramalan Ekstrapolasi, gambar garis putus-putus ke titik ramalan
            if (forecastPoint && forecastPoint.isExtrapolation) {
                const anchorX = forecastPoint.x < xMinData ? xMinData : xMaxData;
                const anchorY = aRaw + bRaw * anchorX;
                ctx.setLineDash([6, 4]);
                ctx.strokeStyle = '#7c3aed';
                ctx.lineWidth = 2.2;
                ctx.beginPath();
                ctx.moveTo(toPxX(anchorX), toPxY(anchorY));
                ctx.lineTo(toPxX(forecastPoint.x), toPxY(forecastPoint.y_hat));
                ctx.stroke();
            }
            ctx.restore();
        }

        hitTargetsMain = [];

        // 5. Titik Pengamatan Asli (Biru)
        rows.forEach((r, idx) => {
            const px = toPxX(r.x_raw);
            const py = toPxY(r.y_raw);
            const isHover = hoverMainItem && hoverMainItem.kind === 'obs' && hoverMainItem.idx === idx;
            hitTargetsMain.push({ kind: 'obs', idx, px, py, row: r });

            if (isHover) {
                ctx.beginPath();
                ctx.arc(px, py, 10, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(37, 99, 235, 0.2)';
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

        // 6. Titik Uji di sepanjang garis regresi (Diamond Hijau)
        if (showTestPoints) {
            testPoints.forEach((tp, idx) => {
                if (!tp || !Number.isFinite(tp.x) || !Number.isFinite(tp.y_hat)) return;
                const px = toPxX(tp.x);
                const py = toPxY(tp.y_hat);
                const isHover = hoverMainItem && hoverMainItem.kind === 'tp' && hoverMainItem.idx === idx;
                hitTargetsMain.push({ kind: 'tp', idx, px, py, tp });

                const rad = isHover ? 8 : 6.2;
                ctx.save();
                ctx.beginPath();
                ctx.moveTo(px, py - rad);
                ctx.lineTo(px + rad, py);
                ctx.lineTo(px, py + rad);
                ctx.lineTo(px - rad, py);
                ctx.closePath();
                ctx.fillStyle = '#16a34a';
                ctx.fill();
                ctx.lineWidth = 1.8;
                ctx.strokeStyle = '#ffffff';
                ctx.stroke();

                if (showTPLabels || isHover) {
                    const lbl = `P${tp.no} (${fmtTick(tp.x)} ; ${fmtTick(tp.y_hat)})`;
                    ctx.font = 'bold 10px Segoe UI, sans-serif';
                    const lblW = ctx.measureText(lbl).width + 8;
                    const offsetDir = (idx % 2 === 0) ? -1 : 1;
                    let lx = px;
                    if (lx - lblW / 2 < padLeft + 2) lx = padLeft + lblW / 2 + 2;
                    if (lx + lblW / 2 > w - padRight - 2) lx = w - padRight - lblW / 2 - 2;
                    const ly = offsetDir < 0 ? (py - rad - 8) : (py + rad + 13);

                    ctx.fillStyle = 'rgba(255, 255, 255, 0.88)';
                    ctx.fillRect(lx - lblW / 2, ly - 10, lblW, 13);
                    ctx.fillStyle = '#15803d';
                    ctx.textAlign = 'center';
                    ctx.fillText(lbl, lx, ly);
                }
                ctx.restore();
            });
        }

        // 7. Titik Ramalan (jika diisi user)
        if (forecastPoint && Number.isFinite(forecastPoint.x)) {
            const px = toPxX(forecastPoint.x);
            const py = toPxY(forecastPoint.y_hat);
            const isHover = hoverMainItem && hoverMainItem.kind === 'forecast';
            hitTargetsMain.push({ kind: 'forecast', idx: 0, px, py, fp: forecastPoint });

            ctx.save();
            ctx.beginPath();
            ctx.arc(px, py, isHover ? 11 : 9, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(124, 58, 237, 0.22)';
            ctx.fill();

            // Gambar bentuk bintang / marker menonjol ungu
            const spikes = 5;
            const outerR = isHover ? 8.5 : 7;
            const innerR = outerR * 0.48;
            ctx.beginPath();
            for (let i = 0; i < spikes * 2; i++) {
                const rLen = (i % 2 === 0) ? outerR : innerR;
                const ang = (i * Math.PI) / spikes - Math.PI / 2;
                const sx = px + Math.cos(ang) * rLen;
                const sy = py + Math.sin(ang) * rLen;
                if (i === 0) ctx.moveTo(sx, sy);
                else ctx.lineTo(sx, sy);
            }
            ctx.closePath();
            ctx.fillStyle = '#7c3aed';
            ctx.fill();
            ctx.lineWidth = 1.5;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();

            ctx.fillStyle = '#5b21b6';
            ctx.font = 'bold 11px Segoe UI, sans-serif';
            ctx.textAlign = px > w - 120 ? 'right' : 'left';
            ctx.fillText(
                `${forecastPoint.isExtrapolation ? 'Ekstrapolasi' : 'Interpolasi'} (${fmtTick(forecastPoint.x)}, ${fmtTick(forecastPoint.y_hat)})`,
                px > w - 120 ? px - 11 : px + 11,
                py - 9
            );
            ctx.restore();
        }

        // 8. Kotak Persamaan Regresi
        const eqText = dataReg.regresi.persamaan;
        const subEqText = `Rentang X: [${dataReg.rentang.x_min}, ${dataReg.rentang.x_max}]`;
        ctx.font = 'bold 12px Consolas, monospace';
        const w1 = ctx.measureText(eqText).width;
        ctx.font = '11px Segoe UI, sans-serif';
        const w2 = ctx.measureText(subEqText).width;
        const boxW = Math.max(w1, w2) + 22;
        const boxH = 42;
        const boxX = (bRaw >= 0) ? (padLeft + 12) : (w - padRight - boxW - 12);
        const boxY = padTop + 10;

        ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
        ctx.strokeStyle = '#bfdbfe';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        if (ctx.roundRect) ctx.roundRect(boxX, boxY, boxW, boxH, 8);
        else ctx.rect(boxX, boxY, boxW, boxH);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#b91c1c';
        ctx.font = 'bold 12px Consolas, monospace';
        ctx.textAlign = 'left';
        ctx.fillText(eqText, boxX + 11, boxY + 17);

        ctx.fillStyle = '#334155';
        ctx.font = '11px Segoe UI, sans-serif';
        ctx.fillText(subEqText, boxX + 11, boxY + 33);

        // 9. Tooltip Interaktif
        if (hoverMainItem) {
            const pt = hitTargetsMain.find(t => t.kind === hoverMainItem.kind && t.idx === hoverMainItem.idx);
            if (pt) {
                let lines = [];
                if (pt.kind === 'obs') {
                    const r = pt.row;
                    lines = [
                        `Pengamatan #${r.no}`,
                        `X (${dataReg.nama_x}): ${r.x}`,
                        `Y Aktual: ${r.y}`,
                        `Ŷ Prediksi: ${r.y_hat_str}`,
                        `Selisih (Y − Ŷ): ${r.residual_str}`
                    ];
                } else if (pt.kind === 'tp') {
                    const isTpInterp = pt.tp.x >= xMinData && pt.tp.x <= xMaxData;
                    lines = [
                        `Titik Uji P${pt.tp.no} (${isTpInterp ? 'Interpolasi' : 'Ekstrapolasi'})`,
                        `X Uji: ${fmt4(pt.tp.x)}`,
                        `Ŷ Garis Regresi: ${fmt4(pt.tp.y_hat)}`,
                        `Koordinat: (${fmt4(pt.tp.x)} ; ${fmt4(pt.tp.y_hat)})`
                    ];
                } else if (pt.kind === 'forecast') {
                    lines = [
                        `Ramalan (${pt.fp.isExtrapolation ? 'Ekstrapolasi' : 'Interpolasi'})`,
                        `X Input: ${fmt4(pt.fp.x)}`,
                        `Ŷ Prediksi: ${fmt4(pt.fp.y_hat)}`
                    ];
                }

                ctx.font = '12px Segoe UI, sans-serif';
                const maxLineW = Math.max(...lines.map(l => ctx.measureText(l).width));
                const ttW = maxLineW + 22;
                const ttH = lines.length * 18 + 14;

                let ttX = pt.px + 14;
                if (ttX + ttW > w - 10) ttX = pt.px - ttW - 14;
                let ttY = pt.py - ttH / 2;
                if (ttY < 8) ttY = 8;
                if (ttY + ttH > h - 8) ttY = h - ttH - 8;

                ctx.fillStyle = 'rgba(15, 23, 42, 0.94)';
                ctx.beginPath();
                if (ctx.roundRect) ctx.roundRect(ttX, ttY, ttW, ttH, 8);
                else ctx.rect(ttX, ttY, ttW, ttH);
                ctx.fill();

                lines.forEach((line, i) => {
                    ctx.fillStyle = i === 0 ? '#93c5fd' : '#f8fafc';
                    ctx.font = i === 0 ? 'bold 12px Segoe UI, sans-serif' : '12px Segoe UI, sans-serif';
                    ctx.textAlign = 'left';
                    ctx.fillText(line, ttX + 11, ttY + 19 + i * 18);
                });
            }
        }
    }

    function updateMainHover(clientX, clientY) {
        if (!canvasMain) return;
        const rect = canvasMain.getBoundingClientRect();
        const mx = clientX - rect.left;
        const my = clientY - rect.top;

        let closest = null;
        let minDist = 18;
        hitTargetsMain.forEach(pt => {
            const d = Math.hypot(pt.px - mx, pt.py - my);
            if (d < minDist) {
                minDist = d;
                closest = { kind: pt.kind, idx: pt.idx };
            }
        });

        const changed = (!closest && hoverMainItem)
            || (closest && !hoverMainItem)
            || (closest && hoverMainItem && (closest.kind !== hoverMainItem.kind || closest.idx !== hoverMainItem.idx));

        if (changed) {
            hoverMainItem = closest;
            canvasMain.style.cursor = hoverMainItem ? 'pointer' : 'crosshair';
            drawMainScatter();
        }
    }

    if (canvasMain) {
        canvasMain.addEventListener('mousemove', e => updateMainHover(e.clientX, e.clientY));
        canvasMain.addEventListener('mouseleave', () => {
            if (hoverMainItem) {
                hoverMainItem = null;
                drawMainScatter();
            }
        });
        canvasMain.addEventListener('touchstart', e => {
            if (e.touches && e.touches[0]) {
                updateMainHover(e.touches[0].clientX, e.touches[0].clientY);
            }
        }, { passive: true });
    }

    if (btnRegLine) {
        btnRegLine.addEventListener('click', () => {
            showRegLine = !showRegLine;
            btnRegLine.classList.toggle('active', showRegLine);
            drawMainScatter();
        });
    }
    if (btnRegTP) {
        btnRegTP.addEventListener('click', () => {
            showTestPoints = !showTestPoints;
            btnRegTP.classList.toggle('active', showTestPoints);
            drawMainScatter();
        });
    }
    if (btnRegTPLabels) {
        btnRegTPLabels.addEventListener('click', () => {
            showTPLabels = !showTPLabels;
            btnRegTPLabels.classList.toggle('active', showTPLabels);
            drawMainScatter();
        });
    }
    if (btnRegResidual) {
        btnRegResidual.addEventListener('click', () => {
            showResidualLines = !showResidualLines;
            btnRegResidual.classList.toggle('active', showResidualLines);
            drawMainScatter();
        });
    }
    if (btnRegLabels) {
        btnRegLabels.addEventListener('click', () => {
            showPointLabels = !showPointLabels;
            btnRegLabels.classList.toggle('active', showPointLabels);
            drawMainScatter();
        });
    }

    // ==============================================
    // Grafik 2: Grafik Residual / Kekeliruan Taksiran (e_i = Y_i - Yhat_i)
    // ==============================================
    const canvasRes = document.getElementById('canvasRegresiResidual');
    const btnResBar = document.getElementById('btnResModeBar');
    const btnResScatter = document.getElementById('btnResModeScatter');

    let resMode = 'bar'; // 'bar' atau 'scatter'
    let hoverResIdx = -1;
    let hitTargetsRes = [];

    function drawResidualChart() {
        if (!canvasRes || canvasRes.offsetParent === null) return;
        const { ctx, w, h } = setupHiDPICanvas(canvasRes, 290);
        ctx.clearRect(0, 0, w, h);

        const rows = dataReg.tabel_bantuan;
        const n = rows.length;
        const padLeft = 62;
        const padRight = 24;
        const padTop = 26;
        const padBottom = 46;
        const plotW = w - padLeft - padRight;
        const plotH = h - padTop - padBottom;

        const maxAbsRes = Math.max(0.5, ...rows.map(r => Math.abs(Number(r.residual_raw))));
        const eMax = maxAbsRes * 1.22;
        const eMin = -eMax;

        const toPxY = e => padTop + plotH - ((e - eMin) / (eMax - eMin)) * plotH;
        const zeroY = toPxY(0);

        // Grid Y
        ctx.font = '11px Segoe UI, sans-serif';
        const yTicks = 4;
        for (let i = 0; i <= yTicks; i++) {
            const val = eMin + (i / yTicks) * (eMax - eMin);
            const py = toPxY(val);
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padLeft, py);
            ctx.lineTo(w - padRight, py);
            ctx.stroke();

            ctx.fillStyle = '#64748b';
            ctx.textAlign = 'right';
            ctx.fillText(fmtTick(val), padLeft - 8, py + 3.5);
        }

        // Garis acuan nol (e = 0) tegas
        ctx.strokeStyle = '#334155';
        ctx.lineWidth = 1.6;
        ctx.beginPath();
        ctx.moveTo(padLeft, zeroY);
        ctx.lineTo(w - padRight, zeroY);
        ctx.stroke();

        ctx.fillStyle = '#334155';
        ctx.font = 'bold 10.5px Segoe UI, sans-serif';
        ctx.textAlign = 'left';
        ctx.fillText('e = 0', padLeft + 6, zeroY - 5);

        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 1;
        ctx.strokeRect(padLeft, padTop, plotW, plotH);

        // Label Sumbu
        ctx.fillStyle = '#334155';
        ctx.font = 'bold 12px Segoe UI, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('Urutan Data Pengamatan (No)', padLeft + plotW / 2, h - 10);

        ctx.save();
        ctx.translate(16, padTop + plotH / 2);
        ctx.rotate(-Math.PI / 2);
        ctx.fillText('Residual eᵢ = Yᵢ − Ŷᵢ', 0, 0);
        ctx.restore();

        const stepW = plotW / n;
        const barW = Math.min(34, Math.max(8, stepW * 0.56));
        hitTargetsRes = [];

        rows.forEach((r, idx) => {
            const cx = padLeft + (idx + 0.5) * stepW;
            const eVal = Number(r.residual_raw);
            const py = toPxY(eVal);
            const isHover = idx === hoverResIdx;
            const isPos = eVal >= 0;
            const color = isPos ? (isHover ? '#0f766e' : '#14b8a6') : (isHover ? '#b91c1c' : '#ef4444');

            hitTargetsRes.push({ idx, px: cx, py, row: r });

            if (resMode === 'bar') {
                const topY = Math.min(zeroY, py);
                const barH = Math.max(2, Math.abs(py - zeroY));
                ctx.fillStyle = color;
                ctx.globalAlpha = isHover ? 0.95 : 0.82;
                ctx.fillRect(cx - barW / 2, topY, barW, barH);
                ctx.globalAlpha = 1;
                if (isHover) {
                    ctx.strokeStyle = '#0f172a';
                    ctx.lineWidth = 1.5;
                    ctx.strokeRect(cx - barW / 2, topY, barW, barH);
                }
            } else {
                // Scatter / Lollipop mode
                ctx.strokeStyle = '#94a3b8';
                ctx.lineWidth = 1.2;
                ctx.beginPath();
                ctx.moveTo(cx, zeroY);
                ctx.lineTo(cx, py);
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(cx, py, isHover ? 6.8 : 5.2, 0, Math.PI * 2);
                ctx.fillStyle = color;
                ctx.fill();
                ctx.lineWidth = 1.6;
                ctx.strokeStyle = '#ffffff';
                ctx.stroke();
            }

            // Label X (tampilkan semua jika n <= 20, atau loncat jika n besar)
            if (n <= 20 || idx % Math.ceil(n / 15) === 0 || idx === n - 1) {
                ctx.fillStyle = '#475569';
                ctx.font = '11px Segoe UI, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(`#${r.no}`, cx, padTop + plotH + 16);
            }
        });

        // Tooltip Residual
        if (hoverResIdx >= 0 && hitTargetsRes[hoverResIdx]) {
            const pt = hitTargetsRes[hoverResIdx];
            const r = pt.row;
            const lines = [
                `Data #${r.no} (X = ${r.x})`,
                `Y Aktual: ${r.y} | Ŷ Prediksi: ${r.y_hat_str}`,
                `Residual (eᵢ): ${r.residual_str}`,
                `Kuadrat Residual (eᵢ²): ${r.res_sq_str}`
            ];

            ctx.font = '12px Segoe UI, sans-serif';
            const maxLineW = Math.max(...lines.map(l => ctx.measureText(l).width));
            const ttW = maxLineW + 22;
            const ttH = lines.length * 18 + 14;

            let ttX = pt.px + 12;
            if (ttX + ttW > w - 10) ttX = pt.px - ttW - 12;
            let ttY = pt.py - ttH / 2;
            if (ttY < 8) ttY = 8;
            if (ttY + ttH > h - 8) ttY = h - ttH - 8;

            ctx.fillStyle = 'rgba(15, 23, 42, 0.94)';
            ctx.beginPath();
            if (ctx.roundRect) ctx.roundRect(ttX, ttY, ttW, ttH, 8);
            else ctx.rect(ttX, ttY, ttW, ttH);
            ctx.fill();

            lines.forEach((line, i) => {
                ctx.fillStyle = i === 0 ? '#93c5fd' : '#f8fafc';
                ctx.font = i === 0 ? 'bold 12px Segoe UI, sans-serif' : '12px Segoe UI, sans-serif';
                ctx.textAlign = 'left';
                ctx.fillText(line, ttX + 11, ttY + 19 + i * 18);
            });
        }
    }

    function updateResHover(clientX, clientY) {
        if (!canvasRes) return;
        const rect = canvasRes.getBoundingClientRect();
        const mx = clientX - rect.left;

        let closest = -1;
        let minDist = 24;
        hitTargetsRes.forEach(pt => {
            const d = Math.abs(pt.px - mx);
            if (d < minDist) {
                minDist = d;
                closest = pt.idx;
            }
        });

        if (closest !== hoverResIdx) {
            hoverResIdx = closest;
            canvasRes.style.cursor = hoverResIdx >= 0 ? 'pointer' : 'crosshair';
            drawResidualChart();
        }
    }

    if (canvasRes) {
        canvasRes.addEventListener('mousemove', e => updateResHover(e.clientX, e.clientY));
        canvasRes.addEventListener('mouseleave', () => {
            if (hoverResIdx !== -1) {
                hoverResIdx = -1;
                drawResidualChart();
            }
        });
        canvasRes.addEventListener('touchstart', e => {
            if (e.touches && e.touches[0]) {
                updateResHover(e.touches[0].clientX, e.touches[0].clientY);
            }
        }, { passive: true });
    }

    if (btnResBar && btnResScatter) {
        btnResBar.addEventListener('click', () => {
            resMode = 'bar';
            btnResBar.classList.add('active');
            btnResScatter.classList.remove('active');
            drawResidualChart();
        });
        btnResScatter.addEventListener('click', () => {
            resMode = 'scatter';
            btnResScatter.classList.add('active');
            btnResBar.classList.remove('active');
            drawResidualChart();
        });
    }

    window.addEventListener('resize', () => {
        drawMainScatter();
        drawResidualChart();
    });

    drawMainScatter();
    drawResidualChart();
})();
