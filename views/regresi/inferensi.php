    <?php
        $hr = $hasil_regresi;
        $tot = $hr['total'];
        $mean = $hr['mean'];
        $reg = $hr['regresi'];
        $inf = $hr['inferensi'];
    ?>
    <div class="card">
        <div class="section-title regresi-accordion-header">
            <span>Variansi, Interval Konfidensi &amp; Uji Hipotesis (Uji-t)</span>
            <div style="display:flex;align-items:center;gap:8px;">
                <?php if (!empty($inf['tersedia'])): ?>
                    <span class="rumus">dk = n &minus; 2 = <?= $inf['df'] ?></span>
                <?php endif; ?>
                <button type="button" id="btnToggleInferensi" class="btn-preset-korelasi" aria-expanded="true">Sembunyikan</button>
            </div>
        </div>

        <div id="panelInferensiBody">
            <?php if (empty($inf['tersedia'])): ?>
                <div class="error" style="margin-bottom:0;">
                    Analisis inferensi (variansi kekeliruan standar, interval konfidensi, dan uji-t) memerlukan jumlah data <strong>n &gt; 2</strong> agar derajat kebebasan (dk = n &minus; 2) bernilai positif.
                </div>
            <?php else: ?>
                <?php
                    $alphaAktif = $inf['alpha_aktif'];
                    $ci = $inf['opsi_konfidensi'][$alphaAktif];
                    $uji = $inf['uji_t'];
                ?>

                <!-- A. Variansi & Kekeliruan Standar -->
                <h3 class="regresi-subhead">A. Variansi &amp; Kekeliruan Standar (Standard Error)</h3>
                <div class="stats-grid" style="margin-bottom: 18px;">
                    <!-- 1. s^2_Y.X dan s_Y.X -->
                    <div class="stat-card">
                        <div>
                            <div class="stat-header">
                                <span class="stat-num">1</span>
                                <span class="stat-title">Kekeliruan Standar Taksiran (s<sub>Y.X</sub>)</span>
                            </div>
                            <div class="stat-value-box">
                                <div class="nilai-utama">s²<sub>Y.X</sub> = <?= $inf['s2_yx_str'] ?> <small style="font-size:13.5px;color:var(--primary);">(s<sub>Y.X</sub> = <?= $inf['s_yx_str'] ?>)</small></div>
                                <div class="sub-nilai subst-block">
                                    s²<sub>Y.X</sub> = <?= $tot['sum_res_sq_str'] ?> / (<?= $tot['n'] ?> &minus; 2) = <?= $tot['sum_res_sq_str'] ?> / <?= $inf['df'] ?> = <strong><?= $inf['s2_yx_str'] ?></strong><br>
                                    s<sub>Y.X</sub> = &radic;<?= $inf['s2_yx_str'] ?> = <strong><?= $inf['s_yx_str'] ?></strong>
                                </div>
                            </div>
                        </div>
                        <div><span class="rumus">s²<sub>Y.X</sub> = &Sigma;(Y &minus; Ŷ)² / (n &minus; 2) &nbsp;|&nbsp; s<sub>Y.X</sub> = &radic;s²<sub>Y.X</sub></span></div>
                    </div>

                    <!-- 2. s^2_b dan s_b -->
                    <div class="stat-card">
                        <div>
                            <div class="stat-header">
                                <span class="stat-num">2</span>
                                <span class="stat-title">Variansi &amp; SE Koefisien b (s<sub>b</sub>)</span>
                            </div>
                            <div class="stat-value-box">
                                <div class="nilai-utama">s²<sub>b</sub> = <?= $inf['s2_b_str'] ?> <small style="font-size:13.5px;color:var(--primary);">(s<sub>b</sub> = <?= $inf['s_b_str'] ?>)</small></div>
                                <div class="sub-nilai subst-block">
                                    s²<sub>b</sub> = <?= $inf['s2_yx_str'] ?> / <?= $tot['sum_x_min_xbar_sq_str'] ?> = <strong><?= $inf['s2_b_str'] ?></strong><br>
                                    s<sub>b</sub> = &radic;<?= $inf['s2_b_str'] ?> = <strong><?= $inf['s_b_str'] ?></strong>
                                </div>
                            </div>
                        </div>
                        <div><span class="rumus">s²<sub>b</sub> = s²<sub>Y.X</sub> / &Sigma;(X &minus; X̄)² &nbsp;|&nbsp; s<sub>b</sub> = &radic;s²<sub>b</sub></span></div>
                    </div>

                    <!-- 3. s^2_a dan s_a -->
                    <div class="stat-card">
                        <div>
                            <div class="stat-header">
                                <span class="stat-num">3</span>
                                <span class="stat-title">Variansi &amp; SE Koefisien a (s<sub>a</sub>)</span>
                            </div>
                            <div class="stat-value-box">
                                <div class="nilai-utama">s²<sub>a</sub> = <?= $inf['s2_a_str'] ?> <small style="font-size:13.5px;color:var(--primary);">(s<sub>a</sub> = <?= $inf['s_a_str'] ?>)</small></div>
                                <div class="sub-nilai subst-block">
                                    s²<sub>a</sub> = <?= $inf['s2_yx_str'] ?> &times; (1/<?= $tot['n'] ?> + <?= $mean['x_bar_str'] ?>² / <?= $tot['sum_x_min_xbar_sq_str'] ?>) = <strong><?= $inf['s2_a_str'] ?></strong><br>
                                    s<sub>a</sub> = &radic;<?= $inf['s2_a_str'] ?> = <strong><?= $inf['s_a_str'] ?></strong>
                                </div>
                            </div>
                        </div>
                        <div><span class="rumus">s²<sub>a</sub> = s²<sub>Y.X</sub> &middot; (1/n + X̄² / &Sigma;(X &minus; X̄)²)</span></div>
                    </div>
                </div>

                <!-- B & C: Interval Konfidensi & Uji Hipotesis (Uji-t) -->
                <div class="regresi-split-grid">
                    <!-- B. Interval Konfidensi -->
                    <div class="regresi-subpanel">
                        <div class="regresi-subpanel-header">
                            <h3 style="margin:0;font-size:15px;">B. Interval Konfidensi (&theta;₁ dan &theta;₂)</h3>
                            <div class="opt-field">
                                <label for="selectAlphaKonfidensi" style="font-size:12.5px;">Koefisien Konfidensi (&alpha;):</label>
                                <select id="selectAlphaKonfidensi" class="input-select-opt" style="padding:5px 10px;font-size:13px;">
                                    <option value="0.90" <?= $alphaAktif === '0.90' ? 'selected' : '' ?>>90% (0.90)</option>
                                    <option value="0.95" <?= $alphaAktif === '0.95' ? 'selected' : '' ?>>95% (0.95)</option>
                                    <option value="0.99" <?= $alphaAktif === '0.99' ? 'selected' : '' ?>>99% (0.99)</option>
                                </select>
                            </div>
                        </div>

                        <div class="stat-value-box" style="margin-top:12px;margin-bottom:0;" id="ciDisplayBox">
                            <div class="sub-nilai" style="margin-bottom:8px;">
                                Nilai Kritis Student-t dua arah (dk = <?= $inf['df'] ?>, &alpha; = <span id="ciPersenLabel"><?= $ci['persen'] ?>%</span>):
                                <strong>t<sub>tabel</sub> = <span id="ciTTabel"><?= $ci['t_tabel_str'] ?></span></strong>
                            </div>
                            <div class="ci-item-block">
                                <strong>1. Interval &theta;₁ (Konstanta / Intersep):</strong>
                                <div class="sub-nilai subst-block" id="ciTheta1Subst">
                                    <?= $reg['a_str'] ?> &minus; (<?= $ci['t_tabel_str'] ?> &times; <?= $inf['s_a_str'] ?>) &lt; &theta;₁ &lt; <?= $reg['a_str'] ?> + (<?= $ci['t_tabel_str'] ?> &times; <?= $inf['s_a_str'] ?>)<br>
                                    <span class="ci-result-pill"><?= $ci['ci_a_low_str'] ?> &lt; &theta;₁ &lt; <?= $ci['ci_a_high_str'] ?></span>
                                </div>
                            </div>
                            <div class="ci-item-block" style="margin-top:10px;">
                                <strong>2. Interval &theta;₂ (Koefisien Arah / Slope):</strong>
                                <div class="sub-nilai subst-block" id="ciTheta2Subst">
                                    <?= $reg['b_str'] ?> &minus; (<?= $ci['t_tabel_str'] ?> &times; <?= $inf['s_b_str'] ?>) &lt; &theta;₂ &lt; <?= $reg['b_str'] ?> + (<?= $ci['t_tabel_str'] ?> &times; <?= $inf['s_b_str'] ?>)<br>
                                    <span class="ci-result-pill"><?= $ci['ci_b_low_str'] ?> &lt; &theta;₂ &lt; <?= $ci['ci_b_high_str'] ?></span>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:8px;"><span class="rumus">a &minus; t&middot;s<sub>a</sub> &lt; &theta;₁ &lt; a + t&middot;s<sub>a</sub> &nbsp;|&nbsp; b &minus; t&middot;s<sub>b</sub> &lt; &theta;₂ &lt; b + t&middot;s<sub>b</sub></span></div>
                    </div>

                    <!-- C. Uji Hipotesis Independensi Y terhadap X (Uji-t) -->
                    <div class="regresi-subpanel">
                        <div class="regresi-subpanel-header">
                            <h3 style="margin:0;font-size:15px;">C. Uji Hipotesis Independensi (Uji-t)</h3>
                            <div class="opt-field">
                                <label for="inputTheta20" style="font-size:12.5px;">Nilai &theta;₂₀:</label>
                                <input type="number" step="any" id="inputTheta20" value="<?= htmlspecialchars((string)$inf['theta2_0']) ?>" class="input-opt-num" style="width:92px;padding:5px 8px;font-size:13px;">
                            </div>
                        </div>

                        <div class="stat-value-box" style="margin-top:12px;margin-bottom:0;" id="ujiTDisplayBox">
                            <div class="sub-nilai" style="margin-bottom:6px;">
                                <strong>H₀:</strong> &theta;₂ = <span id="ujiTheta20Label"><?= $inf['theta2_0'] ?></span> &nbsp;|&nbsp;
                                <strong>H₁:</strong> &theta;₂ &ne; <span id="ujiTheta20AltLabel"><?= $inf['theta2_0'] ?></span>
                            </div>
                            <div class="sub-nilai subst-block" id="ujiTSubst">
                                t<sub>hitung</sub> = (b &minus; &theta;₂₀) / s<sub>b</sub> = (<?= $reg['b_str'] ?> &minus; <?= $inf['theta2_0'] ?>) / <?= $inf['s_b_str'] ?> = <strong><?= $uji['t_hitung_str'] ?></strong><br>
                                Pembandingan: |t<sub>hitung</sub>| = <strong><?= $uji['abs_t_hitung_str'] ?></strong>
                                <?= $uji['tolak_h0'] ? '&gt;' : '&le;' ?>
                                t<sub>tabel</sub> = <strong><?= $uji['t_tabel_str'] ?></strong> (dk = <?= $inf['df'] ?>)
                            </div>
                            <div id="ujiTDecisionBox" class="uji-t-decision <?= $uji['tolak_h0'] ? 'decision-reject' : 'decision-fail' ?>">
                                <strong>Keputusan:</strong> <?= htmlspecialchars($uji['keputusan']) ?>
                            </div>
                        </div>
                        <div style="margin-top:8px;"><span class="rumus">t<sub>hitung</sub> = (b &minus; &theta;₂₀) / s<sub>b</sub> &nbsp;|&nbsp; Tolak H₀ jika |t<sub>hitung</sub>| &gt; t<sub>tabel</sub></span></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
