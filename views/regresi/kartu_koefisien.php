    <?php
        $hr = $hasil_regresi;
        $tot = $hr['total'];
        $mean = $hr['mean'];
        $reg = $hr['regresi'];
        $interp = $hr['interpretasi'];

        $boxClass = 'interp-neutral';
        if ($interp['kode_arah'] === 'positif') {
            $boxClass = 'interp-pos';
        } elseif ($interp['kode_arah'] === 'negatif') {
            $boxClass = 'interp-neg';
        }
    ?>
    <div class="card">
        <div class="section-title">
            <span>Perhitungan Koefisien &amp; Persamaan Regresi Linear Sederhana</span>
            <span class="rumus">Ketelitian 4 desimal (0.0000) &nbsp;|&nbsp; X̄ = <?= $mean['x_bar_str'] ?> &nbsp;|&nbsp; Ȳ = <?= $mean['y_bar_str'] ?></span>
        </div>

        <!-- Banner Persamaan Regresi & Interpretasi Otomatis -->
        <div class="interp-box <?= $boxClass ?>" style="margin-bottom: 16px;">
            <div class="regresi-eq-banner">
                <div>
                    <div class="regresi-eq-label">Persamaan Regresi Linear Sederhana (<code>Ŷ = a + bX</code>):</div>
                    <div class="regresi-eq-main"><?= htmlspecialchars($reg['persamaan']) ?></div>
                </div>
                <div class="interp-badges">
                    <span class="mini-pill mini-pill-active">Konstanta (a / &beta;₀) = <strong><?= $reg['a_str'] ?></strong></span>
                    <span class="mini-pill mini-pill-active">Koefisien Arah (b / &beta;₁) = <strong><?= $reg['b_str'] ?></strong></span>
                </div>
            </div>
            <hr class="divider-line" style="margin: 12px 0;">
            <div class="regresi-interp-list">
                <p style="margin: 0 0 6px 0;"><strong>Interpretasi Konstanta (a):</strong> <?= htmlspecialchars($interp['interp_a']) ?></p>
                <p style="margin: 0;"><strong>Interpretasi Koefisien Arah (b):</strong> <?= htmlspecialchars($interp['interp_b']) ?></p>
            </div>
        </div>

        <div class="stats-grid stats-grid-regresi-2">
            <!-- 1. Koefisien Arah / Slope (b) -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">1</span>
                        <span class="stat-title">Koefisien Arah / Slope (b)</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">b = <?= $reg['b_str'] ?></div>
                        <div class="sub-nilai subst-block">
                            b = [n(&Sigma;XY) &minus; (&Sigma;X)(&Sigma;Y)] / [n(&Sigma;X²) &minus; (&Sigma;X)²]<br>
                            b = [(<?= $tot['n'] ?> &times; <?= $tot['sum_xy'] ?>) &minus; (<?= $tot['sum_x'] ?> &times; <?= $tot['sum_y'] ?>)] / [(<?= $tot['n'] ?> &times; <?= $tot['sum_x2'] ?>) &minus; (<?= $tot['sum_x'] ?>)²]<br>
                            b = (<?= $reg['n_sum_xy_str'] ?> &minus; <?= $reg['sum_x_sum_y_str'] ?>) / (<?= $reg['n_sum_x2_str'] ?> &minus; <?= $tot['sum_x_sq_str'] ?>)<br>
                            b = <?= $reg['num_b_str'] ?> / <?= $reg['den_x_str'] ?> = <strong><?= $reg['b_str'] ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">b = (n(&Sigma;XY) &minus; (&Sigma;X)(&Sigma;Y)) / (n(&Sigma;X²) &minus; (&Sigma;X)²)</span></div>
            </div>

            <!-- 2. Konstanta / Intersep (a) & Verifikasi Rumus Singkat -->
            <div class="stat-card">
                <div>
                    <div class="stat-header">
                        <span class="stat-num">2</span>
                        <span class="stat-title">Konstanta / Intersep (a) &amp; Pengecekan Silang</span>
                    </div>
                    <div class="stat-value-box">
                        <div class="nilai-utama">
                            a = <?= $reg['a_str'] ?>
                            <span class="z-pill z-pos" style="font-size:11.5px;vertical-align:middle;margin-left:6px;">Terverifikasi (selisih = <?= $reg['selisih_a_str'] ?>)</span>
                        </div>
                        <div class="sub-nilai subst-block">
                            <strong>Rumus Utama:</strong><br>
                            a = [(&Sigma;Y)(&Sigma;X²) &minus; (&Sigma;X)(&Sigma;XY)] / [n(&Sigma;X²) &minus; (&Sigma;X)²]<br>
                            a = [(<?= $tot['sum_y'] ?> &times; <?= $tot['sum_x2'] ?>) &minus; (<?= $tot['sum_x'] ?> &times; <?= $tot['sum_xy'] ?>)] / (<?= $reg['n_sum_x2_str'] ?> &minus; <?= $tot['sum_x_sq_str'] ?>)<br>
                            a = (<?= $reg['sum_y_sum_x2_str'] ?> &minus; <?= $reg['sum_x_sum_xy_str'] ?>) / <?= $reg['den_x_str'] ?><br>
                            a = <?= $reg['num_a_str'] ?> / <?= $reg['den_x_str'] ?> = <strong><?= $reg['a_str'] ?></strong>
                            <hr style="border:none;border-top:1px dashed #cbd5e1;margin:8px 0;">
                            <strong>Verifikasi Rumus Singkat:</strong><br>
                            a = Ȳ &minus; b &middot; X̄ = <?= $mean['y_bar_str'] ?> &minus; (<?= $reg['b_str'] ?> &times; <?= $mean['x_bar_str'] ?>) = <strong><?= $reg['a_alt_str'] ?></strong>
                        </div>
                    </div>
                </div>
                <div><span class="rumus">a = ((&Sigma;Y)(&Sigma;X²) &minus; (&Sigma;X)(&Sigma;XY)) / (n(&Sigma;X²) &minus; (&Sigma;X)²) &nbsp;|&nbsp; a = Ȳ &minus; b&middot;X̄</span></div>
            </div>
        </div>
    </div>
