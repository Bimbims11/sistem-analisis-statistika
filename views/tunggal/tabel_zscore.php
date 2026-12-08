        <div class="card">
            <div class="section-title">
                <span>12. Tabel Rincian Varians, Standar Deviasi, &amp; Bilangan Baku (Z-Score) &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil['nama_kelompok']) ?></span></span>
                <span class="rumus">s² = &Sigma;(xᵢ - x̄)²/(n-1) &nbsp;|&nbsp; s = &radic;s² &nbsp;|&nbsp; Z = (xᵢ - x̄)/s</span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nilai Data (xᵢ)</th>
                            <th>Selisih (xᵢ - x̄)</th>
                            <th>Kuadrat Selisih (xᵢ - x̄)²</th>
                            <th>Z-Score Sampel</th>
                            <th>Z-Score Populasi</th>
                            <th>Posisi terhadap Mean</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil['bilangan_baku'] as $idx => $item): ?>
                            <?php
                                $zs = $item['z_sampel'];
                                $kuadrat_selisih = round($item['selisih'] * $item['selisih'], 4);
                                if ($zs > 0) {
                                    $pillClass = 'z-pos';
                                    $posText = 'Di atas Mean (+' . $zs . ' SD)';
                                } elseif ($zs < 0) {
                                    $pillClass = 'z-neg';
                                    $posText = 'Di bawah Mean (' . $zs . ' SD)';
                                } else {
                                    $pillClass = 'z-zero';
                                    $posText = 'Tepat pada Mean (0 SD)';
                                }
                            ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td><strong><?= $item['x'] ?></strong></td>
                                <td><?= $item['selisih'] > 0 ? '+' . $item['selisih'] : $item['selisih'] ?></td>
                                <td><?= $kuadrat_selisih ?></td>
                                <td><span class="z-pill <?= $pillClass ?>"><?= $item['z_sampel'] ?></span></td>
                                <td><?= $item['z_populasi'] ?></td>
                                <td><small><?= $posText ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8fafc;font-weight:600;">
                            <td colspan="3" style="text-align:right;">Total &Sigma;(xᵢ - x̄)² :</td>
                            <td><strong><?= $hasil['jumlah_kuadrat_selisih'] ?></strong></td>
                            <td colspan="3">
                                Varians (s²) = <strong style="color:var(--primary);"><?= $hasil['varians']['sampel'] ?></strong> &nbsp;|&nbsp;
                                Standar Deviasi (s) = <strong style="color:var(--primary);"><?= $hasil['simpangan_baku']['sampel'] ?></strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
