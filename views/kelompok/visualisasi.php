    <div class="card">
        <div class="section-title">
            <span>Visualisasi Histogram, Poligon Frekuensi, &amp; Kurva Distribusi &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil_kelompok['nama_kelompok']) ?></span></span>
            <span style="font-size:12.5px;font-weight:400;color:var(--text-muted);">Arahkan kursor / sentuh grafik untuk inspeksi titik kurva</span>
        </div>

        <div class="diagram-card" style="margin-bottom: 18px;">
            <div class="diagram-card-top">
                <div>
                    <h3>Histogram &amp; Poligon Frekuensi</h3>
                    <p class="diagram-sub">Menampilkan frekuensi (fᵢ) setiap kelas interval beserta garis poligon nilai tengah (xᵢ)</p>
                </div>
                <span class="ref-badge-mean">Mean (x̄) = <?= $hasil_kelompok['mean'] ?> | Me = <?= $hasil_kelompok['median']['nilai'] ?> | Mo = <?= $hasil_kelompok['modus']['nilai'] ?></span>
            </div>
            <div class="diagram-canvas-wrap">
                <canvas class="canvas-histogram-kelompok canvas-diagram-data" data-group="<?= $g_idx ?>" style="height: 270px;"></canvas>
            </div>
        </div>

        <div class="kurva-grid">
            <div class="kurva-card">
                <h3>10. Kurva Skewness Data Berkelompok</h3>
                <div class="kurva-badge">
                    Skewness = <?= $hasil_kelompok['skewness']['nilai'] ?> &mdash; <?= htmlspecialchars($hasil_kelompok['skewness']['keterangan']) ?>
                </div>
                <div class="kurva-controls">
                    <button type="button" class="kurva-toggle active btn-klp-normal" data-group="<?= $g_idx ?>">Tampilkan Kurva Normal</button>
                    <button type="button" class="kurva-toggle active btn-klp-pusat" data-group="<?= $g_idx ?>">Garis Mean/Median/Modus</button>
                </div>
                <div class="kurva-canvas-wrap">
                    <canvas class="canvas-skew-kelompok" data-group="<?= $g_idx ?>"></canvas>
                </div>
                <div class="kurva-legend">
                    &bull; <span style="color:#2563eb;font-weight:700;">Biru Arsir</span>: Kurva Data Berkelompok &nbsp;|&nbsp;
                    <span style="color:#94a3b8;font-weight:700;">Abu Putus-putus</span>: Normal Simetris<br>
                    &bull; <span style="color:#dc2626;font-weight:700;">Mean (x̄)</span> = <?= $hasil_kelompok['mean'] ?> &nbsp;|&nbsp;
                    <span style="color:#16a34a;font-weight:700;">Median</span> = <?= $hasil_kelompok['median']['nilai'] ?> &nbsp;|&nbsp;
                    <span style="color:#9333ea;font-weight:700;">Modus (Mo)</span> = <?= $hasil_kelompok['modus']['nilai'] ?>
                </div>
            </div>

            <div class="kurva-card">
                <h3>11. Kurva Kurtosis Persentil Data Berkelompok</h3>
                <div class="kurva-badge">
                    Kurtosis = <?= $hasil_kelompok['kurtosis']['nilai'] ?> &mdash; <?= htmlspecialchars($hasil_kelompok['kurtosis']['keterangan']) ?>
                </div>
                <div class="kurva-controls">
                    <button type="button" class="kurva-toggle active btn-klp-refkurt" data-group="<?= $g_idx ?>">Tampilkan 3 Kurva Referensi</button>
                </div>
                <div class="kurva-canvas-wrap">
                    <canvas class="canvas-kurt-kelompok" data-group="<?= $g_idx ?>"></canvas>
                </div>
                <div class="kurva-legend">
                    &bull; <span style="color:#1e40af;font-weight:700;">Biru Arsir</span>: Kurva Data Anda (K = <?= $hasil_kelompok['kurtosis']['nilai'] ?>)<br>
                    &bull; Kriteria PPT:
                    <span style="color:#dc2626;font-weight:600;">Leptocurtic (&gt; 3)</span>,
                    <span style="color:#16a34a;font-weight:600;">Mesocurtic (= 3)</span>,
                    <span style="color:#d97706;font-weight:600;">Platicurtic (&lt; 3)</span>
                </div>
            </div>
        </div>
    </div>
