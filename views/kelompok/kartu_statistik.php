    <?php
        $hk = $hasil_kelompok;
        $me = $hk['median'];
        $mo = $hk['modus'];
        $ku = $hk['kuartil'];
        $de = $hk['desil'];
        $pe = $hk['persentil'];
        $sk = $hk['skewness'];
        $kt = $hk['kurtosis'];
    ?>
    <div class="card">
        <div class="section-title">
            <span>Hasil Perhitungan Statistik Data Berkelompok &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hk['nama_kelompok']) ?></span></span>
        </div>

        <div class="stats-grid">
            <!-- 1. Rata-rata (Mean) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">1</span>
                        <span class="stat-title">Rata-rata (Mean)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $hk['mean'] ?></div>
                        <div class="sub-nilai">&Sigma;fᵢxᵢ / &Sigma;fᵢ = <?= $hk['total']['fixi'] ?> / <?= $hk['total']['fi'] ?></div>
                    </div>
                </div>
                <div><span class="rumus">x̄ = &Sigma;fᵢxᵢ / &Sigma;fᵢ</span></div>
            </div>

            <!-- 2. Nilai Tengah (Median) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">2</span>
                        <span class="stat-title">Nilai Tengah (Median)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $me['nilai'] ?></div>
                        <div class="sub-nilai">
                            Kelas <?= htmlspecialchars($me['kelas']) ?> &nbsp;|&nbsp; L₀ = <?= $me['L0'] ?>, F = <?= $me['F'] ?>, f = <?= $me['f'] ?>, P = <?= $me['p'] ?>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">Me = L₀ + { ((n/2 - F) / f) &times; P }</span></div>
            </div>

            <!-- 3. Modus -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">3</span>
                        <span class="stat-title">Modus</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $mo['nilai'] ?></div>
                        <div class="sub-nilai">
                            Kelas <?= htmlspecialchars($mo['kelas']) ?> &nbsp;|&nbsp; L₀ = <?= $mo['L0'] ?>, b₁ = <?= $mo['b1'] ?>, b₂ = <?= $mo['b2'] ?>, P = <?= $mo['p'] ?>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">Mo = L₀ + { (b₁ / (b₁ + b₂)) &times; P }</span></div>
            </div>

            <!-- 4. Kuartil (Ki) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">4</span>
                        <span class="stat-title">Kuartil (K₁, K₂, K₃)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="sub-nilai" style="margin-top:0;">
                            K₁: <strong><?= $ku['K1']['nilai'] ?></strong> &nbsp;|&nbsp;
                            K₂: <strong><?= $ku['K2']['nilai'] ?></strong> &nbsp;|&nbsp;
                            K₃: <strong><?= $ku['K3']['nilai'] ?></strong>
                        </div>
                        <div class="sub-nilai">K₃ - K₁ (IQR): <strong><?= $ku['IQR'] ?></strong></div>
                    </div>
                </div>
                <div><span class="rumus">Kᵢ = L₀ + { (((i&middot;n)/4 - F) / f) &times; P }</span></div>
            </div>

            <!-- 5. Desil (Di) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">5</span>
                        <span class="stat-title">Desil (Dᵢ)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">D<?= $de['pilihan_i'] ?> = <?= $de['pilihan']['nilai'] ?></div>
                        <div class="mini-grid-desil">
                            <?php foreach ($de['semua'] as $k_d => $v_d): ?>
                                <span class="mini-pill <?= $k_d === 'D' . $de['pilihan_i'] ? 'mini-pill-active' : '' ?>"><?= $k_d ?>: <strong><?= $v_d['nilai'] ?></strong></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">Dᵢ = L₀ + { (((i&middot;n)/10 - F) / f) &times; P }</span></div>
            </div>

            <!-- 6. Persentil (Pi) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">6</span>
                        <span class="stat-title">Persentil (Pᵢ)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">P<?= $pe['pilihan_i'] ?> = <?= $pe['pilihan']['nilai'] ?></div>
                        <div class="mini-grid-desil">
                            <span class="mini-pill">P₁₀: <strong><?= $pe['P10']['nilai'] ?></strong></span>
                            <span class="mini-pill">P₂₅: <strong><?= $pe['P25']['nilai'] ?></strong></span>
                            <span class="mini-pill">P₅₀: <strong><?= $pe['P50']['nilai'] ?></strong></span>
                            <span class="mini-pill">P₇₅: <strong><?= $pe['P75']['nilai'] ?></strong></span>
                            <span class="mini-pill">P₉₀: <strong><?= $pe['P90']['nilai'] ?></strong></span>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">Pᵢ = L₀ + { (((i&middot;n)/100 - F) / f) &times; P }</span></div>
            </div>

            <!-- 7. Varians (s²) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">7</span>
                        <span class="stat-title">Varians (s²)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $hk['varians']['nilai'] ?></div>
                        <div class="sub-nilai">
                            &Sigma;fᵢ(xᵢ - x̄)² / (n - 1) = <?= $hk['total']['fi_selisih2'] ?> / <?= $hk['n'] - 1 ?>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">s² = &Sigma;fᵢ(xᵢ - x̄)² / (n - 1)</span></div>
            </div>

            <!-- 8. Simpangan Baku / Standar Deviasi (s) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">8</span>
                        <span class="stat-title">Simpangan Baku (s)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $hk['simpangan_baku'] ?></div>
                        <div class="sub-nilai">s = &radic;<?= $hk['varians']['nilai'] ?></div>
                    </div>
                </div>
                <div><span class="rumus">s = &radic;s²</span></div>
            </div>

            <!-- 9. Bilangan Baku (zi) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">9</span>
                        <span class="stat-title">Bilangan Baku (zᵢ)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="mini-grid-desil" style="margin-top:0;">
                            <?php foreach ($hk['tabel_kelas'] as $idx => $row): ?>
                                <span class="mini-pill">x<?= $idx + 1 ?>: <strong><?= $row['zi'] ?></strong></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">zᵢ = (xᵢ - x̄) / s</span></div>
            </div>

            <!-- 10. Skewness -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">10</span>
                        <span class="stat-title">Skewness</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $sk['nilai'] ?></div>
                        <div class="sub-nilai">
                            = <?= htmlspecialchars($sk['substitusi']) ?><br>
                            <strong><?= htmlspecialchars($sk['keterangan']) ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">Skewness = (x̄ - Mo) / s</span></div>
            </div>

            <!-- 11. Kurtosis (Koefisien Kurtosis Persentil) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">11</span>
                        <span class="stat-title">Kurtosis Persentil</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama"><?= $kt['nilai'] ?></div>
                        <div class="sub-nilai">
                            K₁ = <?= $kt['k1'] ?>, K₃ = <?= $kt['k3'] ?> | P₁₀ = <?= $kt['p10'] ?>, P₉₀ = <?= $kt['p90'] ?><br>
                            <strong><?= htmlspecialchars($kt['keterangan']) ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">Kurtosis = [&frac12;(K₃ - K₁)] / (P₉₀ - P₁₀)</span></div>
            </div>
        </div>
    </div>
