    <?php
        $hr = $hasil_regresi;
        $tot = $hr['total'];
        $mean = $hr['mean'];
    ?>
    <div class="card">
        <div class="section-title" style="font-size: 15.5px;">
            <span>Tabel Bantuan Perhitungan Regresi &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hr['nama_x']) ?> (X) vs <?= htmlspecialchars($hr['nama_y']) ?> (Y)</span></span>
            <div class="regresi-summary-badges">
                <span class="mini-pill mini-pill-active"><strong>n</strong> = <?= $tot['n'] ?></span>
                <span class="mini-pill"><strong>&Sigma;X</strong> = <?= $tot['sum_x'] ?></span>
                <span class="mini-pill"><strong>&Sigma;Y</strong> = <?= $tot['sum_y'] ?></span>
                <span class="mini-pill"><strong>&Sigma;XY</strong> = <?= $tot['sum_xy'] ?></span>
                <span class="mini-pill"><strong>&Sigma;X²</strong> = <?= $tot['sum_x2'] ?></span>
                <span class="mini-pill"><strong>X̄</strong> = <?= $mean['x_bar_str'] ?></span>
                <span class="mini-pill"><strong>Ȳ</strong> = <?= $mean['y_bar_str'] ?></span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="tabel-distribusi tabel-regresi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>X<br><small style="font-weight:500;color:var(--text-muted);"><?= htmlspecialchars($hr['nama_x']) ?></small></th>
                        <th>Y<br><small style="font-weight:500;color:var(--text-muted);"><?= htmlspecialchars($hr['nama_y']) ?></small></th>
                        <th>X &middot; Y</th>
                        <th>X²</th>
                        <th>(X &minus; X̄)²</th>
                        <th>Ŷ<br><small style="font-weight:500;color:var(--text-muted);">Taksiran Linear</small></th>
                        <th>Residual<br><small style="font-weight:500;color:var(--text-muted);">(Y &minus; Ŷ)</small></th>
                        <th>(Y &minus; Ŷ)²</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hr['tabel_bantuan'] as $row): ?>
                        <?php
                            $resClass = $row['residual'] > 0 ? 'res-pos' : ($row['residual'] < 0 ? 'res-neg' : '');
                        ?>
                        <tr>
                            <td><?= $row['no'] ?></td>
                            <td><strong><?= $row['x'] ?></strong></td>
                            <td><strong><?= $row['y'] ?></strong></td>
                            <td><?= $row['xy_str'] ?></td>
                            <td><?= $row['x2_str'] ?></td>
                            <td><?= $row['x_min_xbar_sq_str'] ?></td>
                            <td style="color:#1d4ed8;font-weight:600;"><?= $row['y_hat_str'] ?></td>
                            <td class="<?= $resClass ?>"><?= $row['residual_str'] ?></td>
                            <td><?= $row['res_sq_str'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="row-total-dist">
                        <td>Jumlah (&Sigma;) <small style="font-weight:600;color:var(--text-muted);">(n=<?= $tot['n'] ?>)</small></td>
                        <td><?= $tot['sum_x'] ?></td>
                        <td><?= $tot['sum_y'] ?></td>
                        <td><?= $tot['sum_xy'] ?></td>
                        <td><?= $tot['sum_x2'] ?></td>
                        <td><?= $tot['sum_x_min_xbar_sq_str'] ?></td>
                        <td><?= $tot['sum_y_hat_str'] ?></td>
                        <td><?= $tot['sum_residual_str'] ?></td>
                        <td><?= $tot['sum_res_sq_str'] ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
