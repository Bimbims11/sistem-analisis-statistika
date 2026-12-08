        <div class="card">
            <div class="section-title">
                <span>Visualisasi 3 Diagram Data (Batang, Garis, &amp; Lingkaran) &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil['nama_kelompok']) ?></span></span>
                <div class="diagram-global-controls">
                    <span style="font-size:12.5px;color:var(--text-muted);font-weight:600;">Mode Data:</span>
                    <button type="button" class="btn-mode-data active" data-group="<?= $g_idx ?>" data-mode="nilai">Urutan Data (x₁ .. xₙ)</button>
                    <button type="button" class="btn-mode-data" data-group="<?= $g_idx ?>" data-mode="frekuensi">Frekuensi Kemunculan</button>
                </div>
            </div>

            <div class="diagram-3-grid">
                <!-- 1. Diagram Batang -->
                <div class="diagram-card">
                    <div class="diagram-card-top">
                        <div>
                            <h3>1. Diagram Batang (Bar Chart)</h3>
                            <p class="diagram-sub">Visualisasi batang nilai data beserta garis Mean (x̄ = <?= $hasil['mean'] ?>)</p>
                        </div>
                        <span class="ref-badge-mean">Garis Merah: Mean (<?= $hasil['mean'] ?>)</span>
                    </div>
                    <div class="diagram-canvas-wrap">
                        <canvas class="canvas-diagram-data" data-group="<?= $g_idx ?>" data-chart-type="bar"></canvas>
                    </div>
                </div>

                <!-- 2. Diagram Garis -->
                <div class="diagram-card">
                    <div class="diagram-card-top">
                        <div>
                            <h3>2. Diagram Garis (Line Chart)</h3>
                            <p class="diagram-sub">Visualisasi tren garis dari titik-titik data beserta garis Mean (x̄ = <?= $hasil['mean'] ?>)</p>
                        </div>
                        <span class="ref-badge-mean">Garis Merah: Mean (<?= $hasil['mean'] ?>)</span>
                    </div>
                    <div class="diagram-canvas-wrap">
                        <canvas class="canvas-diagram-data" data-group="<?= $g_idx ?>" data-chart-type="line"></canvas>
                    </div>
                </div>

                <!-- 3. Diagram Lingkaran -->
                <div class="diagram-card diagram-card-pie">
                    <div class="diagram-card-top">
                        <div>
                            <h3>3. Diagram Lingkaran (Pie Chart)</h3>
                            <p class="diagram-sub">Proporsi persentase dari data pada <?= htmlspecialchars($hasil['nama_kelompok']) ?></p>
                        </div>
                    </div>
                    <div class="diagram-canvas-wrap">
                        <canvas class="canvas-diagram-data canvas-pie-size" data-group="<?= $g_idx ?>" data-chart-type="pie"></canvas>
                    </div>
                </div>
            </div>
        </div>
