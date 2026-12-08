    <?php
        $hr = $hasil_regresi;
        $reg = $hr['regresi'];
        $ren = $hr['rentang'];
    ?>
    <div class="card">
        <div class="section-title">
            <span>Visualisasi Grafik Interaktif Regresi Linear Sederhana</span>
            <span style="font-size:12.5px;font-weight:400;color:var(--text-muted);">Arahkan kursor / sentuh titik pada grafik untuk melihat detail data</span>
        </div>

        <div class="regresi-charts-stack">
            <!-- Grafik 1 (Utama): Diagram Pencar & Garis Regresi Linear -->
            <div class="diagram-card">
                <div class="diagram-card-top">
                    <div>
                        <h3>Grafik 1: Diagram Pencar (Scatter Plot) &amp; Garis Regresi Linear</h3>
                        <p class="diagram-sub">
                            Menampilkan titik pengamatan (Xᵢ, Yᵢ), garis regresi lurus pada [<?= $ren['x_min'] ?>, <?= $ren['x_max'] ?>], titik uji garis regresi, serta titik ramalan (jika diisi)
                        </p>
                    </div>
                    <span class="ref-badge-mean" style="background:#eff6ff;color:#1d4ed8;border-color:#93c5fd;">
                        <?= htmlspecialchars($reg['persamaan']) ?>
                    </span>
                </div>

                <div class="kurva-controls">
                    <button type="button" class="kurva-toggle active" id="btnRegToggleLine">Garis Regresi (Ŷ = a + bX)</button>
                    <button type="button" class="kurva-toggle active" id="btnRegToggleTestPoints">Titik Uji (<span id="tpToggleCount"><?= count($hr['titik_uji']) ?></span>)</button>
                    <button type="button" class="kurva-toggle <?= count($hr['titik_uji']) <= 7 ? 'active' : '' ?>" id="btnRegToggleTPLabels">Tampilkan Label Koordinat Titik Uji</button>
                    <button type="button" class="kurva-toggle" id="btnRegToggleResidual">Tampilkan Garis Residual (Y &minus; Ŷ)</button>
                    <button type="button" class="kurva-toggle" id="btnRegToggleLabels">Label Nomor Titik</button>
                </div>

                <div class="diagram-canvas-wrap" style="position:relative;">
                    <canvas id="canvasRegresiUtama" class="canvas-scatter-korelasi"></canvas>
                </div>

                <div class="kurva-legend" style="margin-top:12px;">
                    &bull; <span style="color:#2563eb;font-weight:700;">Titik Biru</span>: Pengamatan Asli (Xᵢ, Yᵢ) &nbsp;|&nbsp;
                    <span style="color:#dc2626;font-weight:700;">Garis Merah</span>: Garis Regresi Lurus (<?= htmlspecialchars($reg['persamaan']) ?>) &nbsp;|&nbsp;
                    <span style="color:#16a34a;font-weight:700;">Diamond Hijau</span>: Titik Uji pada Garis Regresi &nbsp;|&nbsp;
                    <span style="color:#7c3aed;font-weight:700;">Bintang Ungu</span>: Titik Ramalan (garis putus-putus jika Ekstrapolasi)
                </div>
            </div>

            <!-- Grafik 2 (Pendukung): Grafik Residual / Kekeliruan Taksiran -->
            <div class="diagram-card">
                <div class="diagram-card-top">
                    <div>
                        <h3>Grafik 2: Grafik Residual / Kekeliruan Taksiran (eᵢ = Yᵢ &minus; Ŷᵢ)</h3>
                        <p class="diagram-sub">
                            Menampilkan sebaran selisih antara Y aktual dan Ŷ prediksi untuk data ke-1 sampai ke-<?= $hr['n'] ?> dengan garis acuan nol (e = 0)
                        </p>
                    </div>
                    <span class="ref-badge-mean" style="background:#f0fdf4;color:#166534;border-color:#86efac;">
                        &Sigma;eᵢ = <?= $hr['total']['sum_residual_str'] ?> &nbsp;|&nbsp; &Sigma;eᵢ² = <?= $hr['total']['sum_res_sq_str'] ?>
                    </span>
                </div>

                <div class="kurva-controls">
                    <button type="button" class="kurva-toggle active" id="btnResModeBar">Grafik Batang Residual</button>
                    <button type="button" class="kurva-toggle" id="btnResModeScatter">Scatter Residual</button>
                </div>

                <div class="diagram-canvas-wrap" style="position:relative;">
                    <canvas id="canvasRegresiResidual" class="canvas-residual-regresi"></canvas>
                </div>

                <div class="kurva-legend" style="margin-top:12px;">
                    &bull; <span style="color:#0f766e;font-weight:700;">Positif (eᵢ &gt; 0)</span>: Nilai aktual di atas garis taksiran &nbsp;|&nbsp;
                    <span style="color:#dc2626;font-weight:700;">Negatif (eᵢ &lt; 0)</span>: Nilai aktual di bawah garis taksiran &nbsp;|&nbsp;
                    <strong>Garis Acuan e = 0</strong>: Kekeliruan taksiran nol
                </div>
            </div>
        </div>
    </div>
