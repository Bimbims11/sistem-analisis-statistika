    <?php
        $hr = $hasil_regresi;
        $reg = $hr['regresi'];
        $ren = $hr['rentang'];
        $tpCountInit = count($hr['titik_uji']);
    ?>
    <div class="card">
        <div class="section-title">
            <span>Tabel Titik Uji Dinamis &amp; Kalkulator Ramalan (Interpolasi / Ekstrapolasi)</span>
            <span class="rumus">Rentang Pengamatan X: [<?= $ren['x_min'] ?> , <?= $ren['x_max'] ?>]</span>
        </div>

        <div class="regresi-split-grid regresi-split-tp">
            <!-- Kiri: Tabel Titik Uji Dinamis Garis Regresi -->
            <div class="regresi-subpanel">
                <div class="regresi-subpanel-header">
                    <div>
                        <h3 style="margin:0;font-size:15px;">
                            <span id="tpDynamicTitle">Tabel <?= $tpCountInit ?> Titik Uji</span>
                            <span class="mini-pill mini-pill-active" id="tpCountBadge" style="margin-left:6px;"><?= $tpCountInit ?> Titik</span>
                        </h3>
                        <p class="hint" style="margin:2px 0 0 0;">Atur jumlah titik (2&ndash;50), sumber nilai X, atau edit manual tiap baris (sinkron real-time ke Grafik 1).</p>
                    </div>
                </div>

                <!-- Panel Kontrol Pemilihan Jumlah Titik Uji -->
                <div class="tp-control-panel">
                    <div class="tp-ctrl-row">
                        <div class="tp-ctrl-field">
                            <label for="inputJumlahTitikUji">Jumlah Titik Uji:</label>
                            <input type="number" id="inputJumlahTitikUji" class="input-opt-num tp-count-input" min="2" max="<?= max(50, (int)$hr['n']) ?>" value="<?= $tpCountInit ?>" aria-label="Jumlah Titik Uji">
                        </div>
                        <div class="tp-ctrl-field" style="flex:1;min-width:190px;">
                            <label for="selectSumberTitikUji">Sumber Nilai X:</label>
                            <select id="selectSumberTitikUji" class="input-select-opt tp-source-select">
                                <option value="merata" selected>Rentang Merata (Interpolasi)</option>
                                <option value="asli">Ambil dari Data Asli</option>
                            </select>
                        </div>
                    </div>
                    <div class="tp-actions-bar">
                        <span class="hint" style="font-weight:600;">Preset Cepat:</span>
                        <button type="button" id="btnPreset5Titik" class="btn-preset-korelasi">5 Titik</button>
                        <button type="button" id="btnIsiSemuaData" class="btn-preset-korelasi btn-preset-alt">Semua Data Asli (<?= $hr['n'] ?> Titik)</button>
                    </div>
                </div>

                <div class="table-responsive tp-table-scroll" style="margin-top:10px;">
                    <table class="tabel-distribusi tabel-titik-uji" style="min-width:560px;">
                        <thead>
                            <tr>
                                <th>Titik</th>
                                <th>Nilai X (Edit)</th>
                                <th>Substitusi Ŷ = a + b(X)</th>
                                <th>Ŷ</th>
                                <th>Koordinat (X ; Ŷ)</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyTitikUji">
                            <?php $disableDel = $tpCountInit <= 2; ?>
                            <?php foreach ($hr['titik_uji'] as $tp): ?>
                                <?php
                                    $tandaB = ($reg['b_raw'] >= 0) ? '+' : '&minus;';
                                    $isInterp = ($tp['x_raw'] >= $ren['x_min_raw'] && $tp['x_raw'] <= $ren['x_max_raw']);
                                ?>
                                <tr data-tp-row="<?= $tp['no'] - 1 ?>">
                                    <td><strong>P<?= $tp['no'] ?></strong></td>
                                    <td>
                                        <input type="number" step="any" class="input-tp-x" data-tp-idx="<?= $tp['no'] - 1 ?>" value="<?= $tp['x_str'] ?>" aria-label="Nilai X Titik Uji <?= $tp['no'] ?>">
                                    </td>
                                    <td class="tp-subst" style="font-family:Consolas,monospace;font-size:11.5px;">
                                        <?= $reg['a_str'] ?> <?= $tandaB ?> <?= $reg['b_abs_str'] ?>(<?= $tp['x_str'] ?>)
                                    </td>
                                    <td class="tp-yhat" style="color:#1d4ed8;font-weight:700;"><?= $tp['y_hat_str'] ?></td>
                                    <td class="tp-coord" style="font-family:Consolas,monospace;font-size:11.5px;">(<?= $tp['x_str'] ?> ; <?= $tp['y_hat_str'] ?>)</td>
                                    <td class="tp-status">
                                        <span class="z-pill <?= $isInterp ? 'z-pos' : 'ramalan-badge-ekstra' ?>" style="font-size:11px;">
                                            <?= $isInterp ? 'Interpolasi' : 'Ekstrapolasi' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-tp-del" data-tp-del="<?= $tp['no'] - 1 ?>" title="Hapus Titik Uji P<?= $tp['no'] ?>" <?= $disableDel ? 'disabled' : '' ?> aria-label="Hapus Titik Uji P<?= $tp['no'] ?>">&times;</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="tp-bottom-bar">
                    <button type="button" id="btnTambahTitikUji" class="btn-tp-add">+ Tambah Titik</button>
                    <span class="hint">Minimal 2 titik uji (tombol hapus nonaktif jika tersisa 2 titik).</span>
                </div>
            </div>

            <!-- Kanan: Kalkulator Ramalan Interaktif -->
            <div class="regresi-subpanel">
                <div class="regresi-subpanel-header">
                    <div>
                        <h3 style="margin:0;font-size:15px;">Kalkulator Ramalan Interaktif</h3>
                        <p class="hint" style="margin:2px 0 0 0;">Hitung taksiran Ŷ secara <em>real-time</em> dan deteksi Interpolasi / Ekstrapolasi.</p>
                    </div>
                </div>

                <div class="ramalan-box">
                    <label for="inputRamalanX">Masukkan Nilai X untuk Diramal (<?= htmlspecialchars($hr['nama_x']) ?>):</label>
                    <div class="ramalan-input-row">
                        <input type="number" step="any" id="inputRamalanX" class="input-ramalan-x" placeholder="Contoh: <?= $hr['mean']['x_bar_str'] ?> atau <?= round($ren['x_max'] + 2, 2) ?>">
                        <button type="button" id="btnHapusRamalan" class="btn-preset-korelasi">Kosongkan</button>
                    </div>

                    <div class="ramalan-quick-chips">
                        <span class="hint">Uji cepat:</span>
                        <button type="button" class="btn-chip-ramalan" data-val="<?= $ren['x_min'] ?>">X<sub>min</sub> (<?= $ren['x_min'] ?>)</button>
                        <button type="button" class="btn-chip-ramalan" data-val="<?= $hr['mean']['x_bar_str'] ?>">X̄ (<?= $hr['mean']['x_bar_str'] ?>)</button>
                        <button type="button" class="btn-chip-ramalan" data-val="<?= $ren['x_max'] ?>">X<sub>max</sub> (<?= $ren['x_max'] ?>)</button>
                        <button type="button" class="btn-chip-ramalan" data-val="<?= round($ren['x_max'] + 5, 2) ?>">Ekstrapolasi (<?= round($ren['x_max'] + 5, 2) ?>)</button>
                    </div>

                    <div id="ramalanResultBox" class="ramalan-result-box">
                        <div class="hint">Masukkan nilai X di atas untuk melihat hasil ramalan Ŷ = <?= htmlspecialchars($reg['persamaan']) ?> dan status Interpolasi/Ekstrapolasi.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
