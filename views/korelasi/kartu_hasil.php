    <?php
        $hk = $hasil_korelasi;
        $tot = $hk['total'];
        $mean = $hk['mean'];
        $reg = $hk['regresi'];
        $kor = $hk['korelasi'];
        $det = $hk['determinasi'];
        $tak = $hk['taksiran'];
        $interp = $hk['interpretasi'];

        $boxClass = 'interp-neutral';
        if ($interp['kode_arah'] === 'positif') {
            $boxClass = 'interp-pos';
        } elseif ($interp['kode_arah'] === 'negatif') {
            $boxClass = 'interp-neg';
        }
        $signB = ($reg['b_raw'] >= 0) ? '+' : '&minus;';
    ?>

    <!-- Kartu Interpretasi Otomatis -->
    <div class="card">
        <div class="section-title">
            <span>Kesimpulan &amp; Interpretasi Otomatis</span>
            <div class="interp-badges">
                <span class="z-pill <?= $interp['kode_arah'] === 'positif' ? 'z-pos' : ($interp['kode_arah'] === 'negatif' ? 'z-neg' : 'z-zero') ?>">
                    <?= htmlspecialchars($interp['arah_judul']) ?>
                </span>
                <span class="kurva-badge" style="margin-bottom:0;">
                    Kekuatan: <?= htmlspecialchars($interp['kekuatan']) ?> (|r| = <?= number_format(abs($kor['r']), 4, '.', '') ?>)
                </span>
            </div>
        </div>

        <div class="interp-box <?= $boxClass ?>">
            <div class="interp-meta">
                <strong>Arah Hubungan:</strong> <?= htmlspecialchars($interp['arah_judul']) ?> (<?= htmlspecialchars($interp['arah_desc']) ?>)
                &nbsp;|&nbsp;
                <strong>Persamaan Regresi:</strong> <code><?= htmlspecialchars($reg['persamaan']) ?></code>
            </div>
            <p class="interp-narasi"><?= htmlspecialchars($interp['narasi']) ?></p>
        </div>
    </div>

    <!-- Kartu Rumus & Langkah Substitusi Angka -->
    <div class="card">
        <div class="section-title">
            <span>Hasil Perhitungan Korelasi &amp; Regresi Linear (Langkah Substitusi)</span>
            <span class="rumus">X̄ = <?= $mean['x_bar_str'] ?> &nbsp;|&nbsp; Ȳ = <?= $mean['y_bar_str'] ?></span>
        </div>

        <div class="stats-grid stats-grid-korelasi">
            <!-- 1. Koefisien Regresi (b) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">1</span>
                        <span class="stat-title">Koefisien Arah / Slope (b)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">b = <?= $reg['b_str'] ?></div>
                        <div class="sub-nilai subst-block">
                            = (<?= $tot['n'] ?> &times; <?= $tot['sum_xy'] ?> &minus; <?= $tot['sum_x'] ?> &times; <?= $tot['sum_y'] ?>) / (<?= $tot['n'] ?> &times; <?= $tot['sum_x2'] ?> &minus; <?= $tot['sum_x'] ?>²)<br>
                            = (<?= $reg['n_sum_xy'] ?> &minus; <?= $reg['sum_x_sum_y'] ?>) / (<?= $reg['n_sum_x2'] ?> &minus; <?= $tot['sum_x_sq'] ?>)<br>
                            = <?= $reg['num_b'] ?> / <?= $reg['den_x'] ?> = <strong><?= $reg['b_str'] ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">b = (n&middot;&Sigma;XY &minus; (&Sigma;X)(&Sigma;Y)) / (n&middot;&Sigma;X² &minus; (&Sigma;X)²)</span></div>
            </div>

            <!-- 2. Konstanta / Intercept (a) & Persamaan Regresi -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">2</span>
                        <span class="stat-title">Konstanta (a) &amp; Persamaan Regresi</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">a = <?= $reg['a_str'] ?> &nbsp;<small style="font-size:13.5px;color:var(--primary);">(<?= htmlspecialchars($reg['persamaan']) ?>)</small></div>
                        <div class="sub-nilai subst-block">
                            X̄ = <?= $tot['sum_x'] ?> / <?= $tot['n'] ?> = <?= $mean['x_bar_str'] ?> &nbsp;|&nbsp; Ȳ = <?= $tot['sum_y'] ?> / <?= $tot['n'] ?> = <?= $mean['y_bar_str'] ?><br>
                            a = <?= $mean['y_bar_str'] ?> &minus; (<?= $reg['b_str'] ?> &times; <?= $mean['x_bar_str'] ?>) = <strong><?= $reg['a_str'] ?></strong><br>
                            Garis Regresi: <strong><?= htmlspecialchars($reg['persamaan']) ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">a = Ȳ &minus; b&middot;X̄ &nbsp;|&nbsp; Ŷ = a + bX</span></div>
            </div>

            <!-- 3. Koefisien Korelasi Pearson (r) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">3</span>
                        <span class="stat-title">Koefisien Korelasi Pearson (r)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">r = <?= $kor['r_str'] ?></div>
                        <div class="sub-nilai subst-block">
                            = (<?= $tot['n'] ?> &times; <?= $tot['sum_xy'] ?> &minus; <?= $tot['sum_x'] ?> &times; <?= $tot['sum_y'] ?>) / &radic;[(<?= $tot['n'] ?> &times; <?= $tot['sum_x2'] ?> &minus; <?= $tot['sum_x'] ?>²)(<?= $tot['n'] ?> &times; <?= $tot['sum_y2'] ?> &minus; <?= $tot['sum_y'] ?>²)]<br>
                            = <?= $reg['num_b'] ?> / &radic;(<?= $reg['den_x'] ?> &times; <?= $kor['den_y'] ?>)<br>
                            = <?= $reg['num_b'] ?> / &radic;<?= $kor['hasil_kali_den'] ?> = <?= $reg['num_b'] ?> / <?= $kor['akar_den_str'] ?> = <strong><?= $kor['r_str'] ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">r = (n&middot;&Sigma;XY &minus; (&Sigma;X)(&Sigma;Y)) / &radic;[(n&middot;&Sigma;X² &minus; (&Sigma;X)²)(n&middot;&Sigma;Y² &minus; (&Sigma;Y)²)]</span></div>
            </div>

            <!-- 4. Verifikasi Korelasi dari Variasi Regresi (Rumus Alternatif) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">4</span>
                        <span class="stat-title">Verifikasi Korelasi (Variasi Regresi)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">
                            r = <?= $kor['r_alt_str'] ?>
                            <span class="z-pill z-pos" style="font-size:11.5px;vertical-align:middle;margin-left:6px;">Identik</span>
                        </div>
                        <div class="sub-nilai subst-block">
                            = (<?= $signB ?>) &times; &radic;[(<?= $tot['sum_y_min_ybar_sq_str'] ?> &minus; <?= $tot['sum_y_min_yhat_sq_str'] ?>) / <?= $tot['sum_y_min_ybar_sq_str'] ?>]<br>
                            = (<?= $signB ?>) &times; &radic;(<?= $tot['variasi_regresi_str'] ?> / <?= $tot['sum_y_min_ybar_sq_str'] ?>)<br>
                            = (<?= $signB ?>) &times; &radic;<?= $det['r2_str'] ?> = <strong><?= $kor['r_alt_str'] ?></strong> (selisih = <?= $kor['selisih_verifikasi'] ?>)
                        </div>
                    </div>
                </div>
                <div><span class="rumus">r = sign(b) &middot; &radic;[(&Sigma;(Y &minus; Ȳ)² &minus; &Sigma;(Y &minus; Ŷ)²) / &Sigma;(Y &minus; Ȳ)²]</span></div>
            </div>

            <!-- 5. Koefisien Determinasi (r²) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">5</span>
                        <span class="stat-title">Koefisien Determinasi (r²)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">r² = <?= $det['r2_str'] ?> <small style="font-size:14px;color:var(--primary);">(<?= $det['persen_model'] ?>%)</small></div>
                        <div class="sub-nilai subst-block">
                            r² = (<?= $kor['r_str'] ?>)² = <strong><?= $det['r2_str'] ?></strong><br>
                            Dijelaskan oleh model: <strong><?= $det['persen_model'] ?>%</strong><br>
                            Faktor lain di luar model: <strong><?= $det['persen_lain'] ?>%</strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">r² = r &times; r &nbsp;|&nbsp; Faktor Lain = (1 &minus; r²) &times; 100%</span></div>
            </div>

            <!-- 6. Kekeliruan Standar Taksiran (S²_Y.X dan S_Y.X) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">6</span>
                        <span class="stat-title">Kekeliruan Standar Taksiran (S<sub>Y.X</sub>)</span>
                    </div>
                    <div class="stat-value-box">
                        <?php if ($tak['tersedia']): ?>
                            <div class="nilai-utama">S<sub>Y.X</sub> = <?= $tak['s_yx_str'] ?> <small style="font-size:13px;color:var(--text-muted);">(S²<sub>Y.X</sub> = <?= $tak['s2_yx_str'] ?>)</small></div>
                            <div class="sub-nilai subst-block">
                                S²<sub>Y.X</sub> = <?= $tot['sum_y_min_yhat_sq_str'] ?> / (<?= $tot['n'] ?> &minus; 2) = <?= $tot['sum_y_min_yhat_sq_str'] ?> / <?= $tak['df'] ?> = <strong><?= $tak['s2_yx_str'] ?></strong><br>
                                S<sub>Y.X</sub> = &radic;<?= $tak['s2_yx_str'] ?> = <strong><?= $tak['s_yx_str'] ?></strong>
                            </div>
                        <?php else: ?>
                            <div class="nilai-utama">Tidak Tersedia</div>
                            <div class="sub-nilai">Memerlukan n &gt; 2 untuk menghitung derajat bebas (n &minus; 2).</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div><span class="rumus">S²<sub>Y.X</sub> = &Sigma;(Y &minus; Ŷ)² / (n &minus; 2) &nbsp;|&nbsp; S<sub>Y.X</sub> = &radic;S²<sub>Y.X</sub></span></div>
            </div>
        </div>
    </div>
