    <?php $st = $hasil_kelompok['sturges']; ?>
    <div class="card">
        <div class="section-title">
            <span>Ringkasan Data &amp; Pembentukan Kelas Interval &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil_kelompok['nama_kelompok']) ?></span></span>
        </div>

        <div class="stats-grid" style="margin-bottom: 16px;">
            <!-- 1. Banyak Kelas (K) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">1</span>
                        <span class="stat-title">Banyak Kelas (K)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">
                            K = <?= $st['k_pakai'] ?>
                            <small style="font-size:12px;font-weight:600;color:var(--text-muted);">(Tabel: <?= $st['k'] ?> baris)</small>
                        </div>
                        <div class="sub-nilai">
                            1 + 3,3 log(<?= $hasil_kelompok['n'] ?>) = <strong><?= $st['k_rumus'] ?></strong>
                            <?php if ($st['k_bawah'] !== $st['k_atas']): ?>
                                &rarr; <?= $st['k_bawah'] ?> atau <?= $st['k_atas'] ?>
                            <?php endif; ?>
                        </div>
                        <?php if ($st['k_bawah'] !== $st['k_atas']): ?>
                            <div class="k-toggle-bar">
                                <button type="button" class="btn-pilih-k <?= $st['k_pakai'] === $st['k_bawah'] ? 'active' : '' ?>" data-k-mode="floor">
                                    Pakai K = <?= $st['k_bawah'] ?> (Bawah)
                                </button>
                                <button type="button" class="btn-pilih-k <?= $st['k_pakai'] === $st['k_atas'] ? 'active' : '' ?>" data-k-mode="ceil">
                                    Pakai K = <?= $st['k_atas'] ?> (Atas)
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div><span class="rumus">K = 1 + 3,3 log(n)</span></div>
            </div>

            <!-- 2. Rentang (R) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">2</span>
                        <span class="stat-title">Rentang (R)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $st['range'] ?></div>
                        <div class="sub-nilai"><?= $st['max'] ?> (Xmax) - <?= $st['min'] ?> (Xmin) = <strong><?= $st['range'] ?></strong></div>
                    </div>
                </div>
                <div><span class="rumus">R = Xmax - Xmin</span></div>
            </div>

            <!-- 3. Panjang Kelas (P) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">3</span>
                        <span class="stat-title">Panjang Kelas (P)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $st['p_bulat'] ?></div>
                        <div class="sub-nilai">
                            <?= $st['range'] ?> / <?= $st['k_pakai'] ?> = <?= $st['p_rumus'] ?> &rarr; <strong><?= $st['p_bulat'] ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">P = R / K</span></div>
            </div>
        </div>

        <div class="data-chips-box" style="margin-bottom: 16px;">
            <strong>Data Terurut (n = <?= $hasil_kelompok['n'] ?>):</strong>
            <?php foreach ($hasil_kelompok['data_urut'] as $d): ?>
                <span class="chip"><?= $d ?></span>
            <?php endforeach; ?>
        </div>

        <div class="section-title" style="margin-top: 6px; font-size: 15.5px;">
            <span>Tabel Distribusi Frekuensi &amp; Tabel Bantuan</span>
            <span class="rumus">&Sigma;fᵢ = <?= $hasil_kelompok['total']['fi'] ?> &nbsp;|&nbsp; &Sigma;fᵢxᵢ = <?= $hasil_kelompok['total']['fixi'] ?> &nbsp;|&nbsp; &Sigma;fᵢxᵢ² = <?= $hasil_kelompok['total']['fixi2'] ?></span>
        </div>

        <div class="table-responsive">
            <table class="tabel-distribusi">
                <thead>
                    <tr>
                        <th>Kls</th>
                        <th>Interval<br>Kelas</th>
                        <th>Tepi Bawah<br>(L₀)</th>
                        <th>Frekuensi<br>(fᵢ)</th>
                        <th>Nilai Tengah<br>(xᵢ)</th>
                        <th>fᵢ &middot; xᵢ</th>
                        <th>Frek. Kum.<br>(Fₖ)</th>
                        <th>xᵢ²</th>
                        <th>fᵢ &middot; xᵢ²</th>
                        <th>fᵢ(xᵢ - x̄)²</th>
                        <th>Bilangan<br>Baku (zᵢ)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasil_kelompok['tabel_kelas'] as $idx => $row): ?>
                        <?php
                            $zi = $row['zi'];
                            $pillClass = $zi > 0 ? 'z-pos' : ($zi < 0 ? 'z-neg' : 'z-zero');
                        ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['interval']) ?></strong></td>
                            <td><?= $row['tepi_bawah'] ?></td>
                            <td><strong><?= $row['f'] ?></strong></td>
                            <td><?= $row['xi'] ?></td>
                            <td><?= $row['fixi'] ?></td>
                            <td><?= $row['fk'] ?></td>
                            <td><?= $row['xi2'] ?></td>
                            <td><?= $row['fixi2'] ?></td>
                            <td><?= $row['fi_selisih2'] ?></td>
                            <td><span class="z-pill <?= $pillClass ?>"><?= $zi ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="row-total-dist">
                        <td colspan="3" style="text-align:right;">Jumlah (&Sigma;) :</td>
                        <td><?= $hasil_kelompok['total']['fi'] ?></td>
                        <td>&mdash;</td>
                        <td><?= $hasil_kelompok['total']['fixi'] ?></td>
                        <td>&mdash;</td>
                        <td>&mdash;</td>
                        <td><?= $hasil_kelompok['total']['fixi2'] ?></td>
                        <td><?= $hasil_kelompok['total']['fi_selisih2'] ?></td>
                        <td>&mdash;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
