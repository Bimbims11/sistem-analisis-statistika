<?php if (count($daftar_hasil_kelompok) > 1): ?>
    <div class="card">
        <div class="section-title">
            <span>Perbandingan Statistik Data Berkelompok Antar Kelompok (<?= count($daftar_hasil_kelompok) ?> Kelompok)</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Parameter Statistik</th>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <th><?= htmlspecialchars($g['nama_kelompok']) ?> <small style="font-weight:400;color:#64748b;">(n=<?= $g['n'] ?>, k=<?= $g['jumlah_kelas'] ?>)</small></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>1. Rata-rata (Mean)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong style="color:#1d4ed8;"><?= $g['mean'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>2. Nilai Tengah (Median)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['median']['nilai'] ?></strong> <small>(<?= htmlspecialchars($g['median']['kelas']) ?>)</small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>3. Modus</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['modus']['nilai'] ?></strong> <small>(<?= htmlspecialchars($g['modus']['kelas']) ?>)</small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>4. Kuartil (K₁ | K₂ | K₃)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><?= $g['kuartil']['K1']['nilai'] ?> | <?= $g['kuartil']['K2']['nilai'] ?> | <?= $g['kuartil']['K3']['nilai'] ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>5. Desil (D<?= $g['desil']['pilihan_i'] ?>)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['desil']['pilihan']['nilai'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>6. Persentil (P<?= $g['persentil']['pilihan_i'] ?>)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['persentil']['pilihan']['nilai'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>7. Varians (s²)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['varians']['nilai'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>8. Simpangan Baku (s)</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['simpangan_baku'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>9. Skewness</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['skewness']['nilai'] ?></strong><br><small><?= htmlspecialchars($g['skewness']['keterangan']) ?></small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>10. Kurtosis Persentil</strong></td>
                        <?php foreach ($daftar_hasil_kelompok as $g): ?>
                            <td><strong><?= $g['kurtosis']['nilai'] ?></strong><br><small><?= htmlspecialchars($g['kurtosis']['keterangan']) ?></small></td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tab Navigasi Pilih Kelompok -->
    <div class="group-tabs-bar">
        <span class="tabs-label">Tampilkan Detail Kelompok:</span>
        <?php foreach ($daftar_hasil_kelompok as $g_idx => $g): ?>
            <button type="button" class="group-tab-btn <?= $g_idx === 0 ? 'active' : '' ?>" data-target-group="<?= $g_idx ?>">
                <?= htmlspecialchars($g['nama_kelompok']) ?>
            </button>
        <?php endforeach; ?>
        <button type="button" class="group-tab-btn" data-target-group="all">
            Tampilkan Semua Sekaligus
        </button>
    </div>
<?php endif; ?>
