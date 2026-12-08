        <div class="card">
            <div class="section-title">
                <span>Hasil Perhitungan Statistik &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil['nama_kelompok']) ?></span></span>
            </div>
            <div class="stats-grid">
                <!-- 1. Mean -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">1</span>
                            <span class="stat-title">Mean (Rata-rata)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['mean'] ?></div>
                            <div class="sub-nilai">&Sigma;x / n = <?= $hasil['total'] ?> / <?= $hasil['n'] ?></div>
                        </div>
                    </div>
                    <div><span class="rumus">x̄ = (&Sigma;x) / n</span></div>
                </div>

                <!-- 2. Median -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">2</span>
                            <span class="stat-title">Median (Nilai Tengah)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['median'] ?></div>
                            <div class="sub-nilai">Titik tengah dari <?= $hasil['n'] ?> data terurut</div>
                        </div>
                    </div>
                    <div>
                        <span class="rumus">Ganjil: x[(n+1)/2] | Genap: (x[n/2]+x[n/2+1])/2</span>
                    </div>
                </div>

                <!-- 3. Modus -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">3</span>
                            <span class="stat-title">Modus</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama">
                                <?= empty($hasil['modus']['nilai']) ? 'Tidak Ada' : implode(', ', $hasil['modus']['nilai']) ?>
                            </div>
                            <div class="sub-nilai"><?= htmlspecialchars($hasil['modus']['keterangan']) ?></div>
                        </div>
                    </div>
                    <div><span class="rumus">Nilai dengan frekuensi tertinggi</span></div>
                </div>

                <!-- 4. Varians -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">4</span>
                            <span class="stat-title">Varians (s²)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['varians']['sampel'] ?> <small style="font-size:12px;font-weight:500;">(Sampel s²)</small></div>
                            <div class="sub-nilai">
                                &Sigma;(xᵢ - x̄)² / (n - 1) = <?= $hasil['jumlah_kuadrat_selisih'] ?> / <?= $hasil['n'] - 1 ?><br>
                                Populasi (&sigma;²): <strong><?= $hasil['varians']['populasi'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div><span class="rumus">s² = &Sigma;(xᵢ - x̄)² / (n - 1)</span></div>
                </div>

                <!-- 5. Standar Deviasi (Simpangan Baku) -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">5</span>
                            <span class="stat-title">Standar Deviasi / Simpangan Baku (s)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['simpangan_baku']['sampel'] ?> <small style="font-size:12px;font-weight:500;">(Sampel s)</small></div>
                            <div class="sub-nilai">
                                s = &radic;<?= $hasil['varians']['sampel'] ?> = <?= $hasil['simpangan_baku']['sampel'] ?><br>
                                Populasi (&sigma;): <strong><?= $hasil['simpangan_baku']['populasi'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div><span class="rumus">s = &radic;s² &nbsp;|&nbsp; &sigma; = &radic;&sigma;²</span></div>
                </div>

                <!-- 6. Kuartil -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">6</span>
                            <span class="stat-title">Kuartil (K₁, K₂, K₃)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="sub-nilai" style="margin-top:0;">
                                K₁: <strong><?= $hasil['kuartil']['Q1'] ?></strong> &nbsp;|&nbsp;
                                K₂: <strong><?= $hasil['kuartil']['Q2'] ?></strong> &nbsp;|&nbsp;
                                K₃: <strong><?= $hasil['kuartil']['Q3'] ?></strong>
                            </div>
                            <div class="sub-nilai">K₃ - K₁ (IQR): <strong><?= $hasil['kuartil']['IQR'] ?></strong></div>
                        </div>
                    </div>
                    <div><span class="rumus">Letak Kᵢ = i(n + 1) / 4</span></div>
                </div>

                <!-- 7. Desil (D10, D20, D30) -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">7</span>
                            <span class="stat-title">Desil (D₁₀, D₂₀, D₃₀)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="sub-nilai" style="margin-top:0;">
                                D₁₀ (D₁): <strong><?= $hasil['desil']['D10'] ?></strong> <small>(Letak: <?= $hasil['desil']['pos_D10'] ?>)</small><br>
                                D₂₀ (D₂): <strong><?= $hasil['desil']['D20'] ?></strong> <small>(Letak: <?= $hasil['desil']['pos_D20'] ?>)</small><br>
                                D₃₀ (D₃): <strong><?= $hasil['desil']['D30'] ?></strong> <small>(Letak: <?= $hasil['desil']['pos_D30'] ?>)</small>
                            </div>
                        </div>
                    </div>
                    <div><span class="rumus">Letak Dᵢ = i(n + 1) / 10</span></div>
                </div>

                <!-- 8. Persentil (P10, P75, P90) -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">8</span>
                            <span class="stat-title">Persentil (P₁₀, P₇₅, P₉₀)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="sub-nilai" style="margin-top:0;">
                                P₁₀: <strong><?= $hasil['persentil']['P10'] ?></strong> <small>(Letak: <?= $hasil['persentil']['pos_P10'] ?>)</small><br>
                                P₇₅: <strong><?= $hasil['persentil']['P75'] ?></strong> <small>(Letak: <?= $hasil['persentil']['pos_P75'] ?>)</small><br>
                                P₉₀: <strong><?= $hasil['persentil']['P90'] ?></strong> <small>(Letak: <?= $hasil['persentil']['pos_P90'] ?>)</small>
                            </div>
                        </div>
                    </div>
                    <div><span class="rumus">Letak Pᵢ = i(n + 1) / 100</span></div>
                </div>

                <!-- 9. Range Data -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">9</span>
                            <span class="stat-title">Range Data (Jangkauan)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['range']['nilai'] ?></div>
                            <div class="sub-nilai"><?= $hasil['range']['max'] ?> (Max) - <?= $hasil['range']['min'] ?> (Min)</div>
                        </div>
                    </div>
                    <div><span class="rumus">R = Xmax - Xmin</span></div>
                </div>

                <!-- 10. Skewness -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">10</span>
                            <span class="stat-title">Skewness (Kesimetrisan)</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['skewness']['nilai'] ?></div>
                            <div class="sub-nilai">
                                = <?= htmlspecialchars($hasil['skewness']['substitusi']) ?><br>
                                <strong><?= htmlspecialchars($hasil['skewness']['keterangan']) ?></strong>
                            </div>
                        </div>
                    </div>
                    <div><span class="rumus">Skewness = (x̄ - Mo) / s</span></div>
                </div>

                <!-- 11. Kurtosis -->
                <div class="stat-card">
                    <div>
                        <div class="stat-header">
                            <span class="stat-num">11</span>
                            <span class="stat-title">Kurtosis Persentil</span>
                        </div>
                        <div class="stat-value-box">
                            <div class="nilai-utama"><?= $hasil['kurtosis']['nilai'] ?></div>
                            <div class="sub-nilai">
                                K₁ = <?= $hasil['kurtosis']['k1'] ?>, K₃ = <?= $hasil['kurtosis']['k3'] ?> |
                                P₁₀ = <?= $hasil['kurtosis']['p10'] ?>, P₉₀ = <?= $hasil['kurtosis']['p90'] ?><br>
                                <strong><?= htmlspecialchars($hasil['kurtosis']['keterangan']) ?></strong>
                            </div>
                        </div>
                    </div>
                    <div><span class="rumus">Kurtosis = [&frac12;(K₃ - K₁)] / (P₉₀ - P₁₀)</span></div>
                </div>
            </div>
        </div>
