        <div class="card">
            <div class="section-title">
                <span>Visualisasi Kurva Skewness &amp; Kurtosis &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil['nama_kelompok']) ?></span></span>
                <span style="font-size:12.5px;font-weight:400;color:var(--text-muted);">Arahkan kursor / sentuh grafik untuk inspeksi titik kurva</span>
            </div>
            <div class="kurva-grid">
                <!-- Kurva Skewness -->
                <div class="kurva-card">
                    <h3>8. Kurva Skewness </h3>
                    <div class="kurva-badge">
                        Skewness = <?= $hasil['skewness']['nilai'] ?> &mdash; <?= htmlspecialchars($hasil['skewness']['keterangan']) ?>
                    </div>
                    <div class="kurva-controls">
                        <button type="button" class="kurva-toggle active btn-toggle-normal" data-group="<?= $g_idx ?>">Tampilkan Kurva Normal</button>
                        <button type="button" class="kurva-toggle active btn-toggle-pusat" data-group="<?= $g_idx ?>">Garis Mean/Median/Modus</button>
                    </div>
                    <div class="kurva-canvas-wrap">
                        <canvas class="canvas-skewness" data-group="<?= $g_idx ?>"></canvas>
                    </div>
                    <div class="kurva-legend">
                        &bull; <span style="color:#2563eb;font-weight:700;">Biru Arsir</span>: Kurva Data Anda &nbsp;|&nbsp;
                        <span style="color:#94a3b8;font-weight:700;">Abu Putus-putus</span>: Normal Simetris<br>
                        &bull; <span style="color:#dc2626;font-weight:700;">Mean (x̄)</span> = <?= $hasil['mean'] ?> &nbsp;|&nbsp;
                        <span style="color:#16a34a;font-weight:700;">Median</span> = <?= $hasil['median'] ?>
                        <?php if (!empty($hasil['modus']['nilai'])): ?>
                            &nbsp;|&nbsp; <span style="color:#9333ea;font-weight:700;">Modus (Mo)</span> = <?= implode(', ', $hasil['modus']['nilai']) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kurva Kurtosis -->
                <div class="kurva-card">
                    <h3>9. Kurva Kurtosis Persentil </h3>
                    <div class="kurva-badge">
                        Kurtosis = <?= $hasil['kurtosis']['nilai'] ?> &mdash; <?= htmlspecialchars($hasil['kurtosis']['keterangan']) ?>
                    </div>
                    <div class="kurva-controls">
                        <button type="button" class="kurva-toggle active btn-toggle-refkurt" data-group="<?= $g_idx ?>">Tampilkan 3 Kurva Referensi</button>
                    </div>
                    <div class="kurva-canvas-wrap">
                        <canvas class="canvas-kurtosis" data-group="<?= $g_idx ?>"></canvas>
                    </div>
                    <div class="kurva-legend">
                        &bull; <span style="color:#1e40af;font-weight:700;">Biru Arsir</span>: Kurva Data Anda (K = <?= $hasil['kurtosis']['nilai'] ?>)<br>
                        &bull; Referensi:
                        <span style="color:#dc2626;font-weight:600;">Leptokurtik (K &gt; 0.263)</span>,
                        <span style="color:#16a34a;font-weight:600;">Mesokurtik (K = 0.263)</span>,
                        <span style="color:#d97706;font-weight:600;">Platikurtik (K &lt; 0.263)</span>
                    </div>
                </div>
            </div>
        </div>
