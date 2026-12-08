    <?php
        $hk = $hasil_korelasi;
        $reg = $hk['regresi'];
        $kor = $hk['korelasi'];
        $det = $hk['determinasi'];
    ?>
    <div class="card">
        <div class="section-title">
            <span>Visualisasi Diagram Pencar (Scatter Plot) &amp; Garis Regresi Linear</span>
            <span style="font-size:12.5px;font-weight:400;color:var(--text-muted);">Arahkan kursor / sentuh titik data untuk melihat detail (No, X, Y, Ŷ)</span>
        </div>

        <div class="diagram-card">
            <div class="diagram-card-top">
                <div>
                    <h3><?= htmlspecialchars($hk['nama_x']) ?> (X) vs <?= htmlspecialchars($hk['nama_y']) ?> (Y)</h3>
                    <p class="diagram-sub">Menampilkan seluruh titik pengamatan (Xᵢ, Yᵢ) beserta garis regresi metode kuadrat terkecil</p>
                </div>
                <span class="ref-badge-mean" style="background:#eff6ff;color:#1d4ed8;border-color:#93c5fd;">
                    <?= htmlspecialchars($reg['persamaan']) ?> &nbsp;|&nbsp; r = <?= $kor['r_str'] ?> &nbsp;|&nbsp; r² = <?= $det['r2_str'] ?> (<?= $det['persen_model'] ?>%)
                </span>
            </div>

            <div class="kurva-controls">
                <button type="button" class="kurva-toggle active" id="btnToggleTrendline">Garis Regresi (Trendline)</button>
                <button type="button" class="kurva-toggle" id="btnToggleResidual">Garis Residual (Y &minus; Ŷ)</button>
                <button type="button" class="kurva-toggle" id="btnTogglePointLabels">Label Nomor Titik</button>
            </div>

            <div class="diagram-canvas-wrap" style="position:relative;">
                <canvas id="canvasScatterKorelasi" class="canvas-scatter-korelasi"></canvas>
            </div>

            <div class="kurva-legend" style="margin-top:12px;">
                &bull; <span style="color:#2563eb;font-weight:700;">Titik Biru</span>: Data Aktual (Xᵢ, Yᵢ) &nbsp;|&nbsp;
                <span style="color:#dc2626;font-weight:700;">Garis Merah</span>: Garis Regresi Linear (<?= htmlspecialchars($reg['persamaan']) ?>) &nbsp;|&nbsp;
                <strong>r²</strong> = <?= $det['r2_str'] ?> (<?= $det['persen_model'] ?>%)
            </div>
        </div>
    </div>
