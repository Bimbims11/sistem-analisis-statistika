<?php if (count($daftar_hasil) > 1): ?>
    <div class="card">
        <div class="section-title">
            <span>Perbandingan Statistik Antar Kelompok (<?= count($daftar_hasil) ?> Kelompok)</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Parameter Statistik</th>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <th><?= htmlspecialchars($g['nama_kelompok']) ?> <small style="font-weight:400;color:#64748b;">(n=<?= $g['n'] ?>)</small></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>1. Mean (Rata-rata)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><strong style="color:#1d4ed8;"><?= $g['mean'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>2. Median (Nilai Tengah)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><strong><?= $g['median'] ?></strong></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>3. Modus</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><?= empty($g['modus']['nilai']) ? 'Tidak Ada' : implode(', ', $g['modus']['nilai']) ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>4. Varians (Sampel s² / Populasi &sigma;²)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><strong><?= $g['varians']['sampel'] ?></strong> / <small><?= $g['varians']['populasi'] ?></small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>5. Standar Deviasi / Simpangan Baku (s / &sigma;)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><strong><?= $g['simpangan_baku']['sampel'] ?></strong> / <small><?= $g['simpangan_baku']['populasi'] ?></small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>6. Kuartil (K₁ | K₂ | K₃)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><?= $g['kuartil']['Q1'] ?> | <?= $g['kuartil']['Q2'] ?> | <?= $g['kuartil']['Q3'] ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>7. Desil (D₁₀ | D₂₀ | D₃₀)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><?= $g['desil']['D10'] ?> | <?= $g['desil']['D20'] ?> | <?= $g['desil']['D30'] ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>8. Persentil (P₁₀ | P₇₅ | P₉₀)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><?= $g['persentil']['P10'] ?> | <?= $g['persentil']['P75'] ?> | <?= $g['persentil']['P90'] ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>9. Range (Jangkauan)</strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><?= $g['range']['nilai'] ?> <small>(<?= $g['range']['min'] ?> s/d <?= $g['range']['max'] ?>)</small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>10. Skewness </strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><strong><?= $g['skewness']['nilai'] ?></strong> <br><small><?= htmlspecialchars($g['skewness']['keterangan']) ?></small></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>11. Kurtosis Persentil </strong></td>
                        <?php foreach ($daftar_hasil as $g): ?>
                            <td><strong><?= $g['kurtosis']['nilai'] ?></strong> <br><small><?= htmlspecialchars($g['kurtosis']['keterangan']) ?></small></td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tab Navigasi Pilih Kelompok -->
    <div class="group-tabs-bar">
        <span class="tabs-label">Tampilkan Detail Kelompok:</span>
        <?php foreach ($daftar_hasil as $g_idx => $g): ?>
            <button type="button" class="group-tab-btn <?= $g_idx === 0 ? 'active' : '' ?>" data-target-group="<?= $g_idx ?>">
                <?= htmlspecialchars($g['nama_kelompok']) ?>
            </button>
        <?php endforeach; ?>
        <button type="button" class="group-tab-btn" data-target-group="all">
            Tampilkan Semua Sekaligus
        </button>
    </div>
<?php endif; ?>

