    <?php
        $hk = $hasil_korelasi;
        $tot = $hk['total'];
    ?>
    <div class="card">
        <div class="section-title" style="font-size: 15.5px;">
            <span>Tabel Bantuan Perhitungan Korelasi &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hk['nama_x']) ?> (X) vs <?= htmlspecialchars($hk['nama_y']) ?> (Y)</span></span>
            <span class="rumus">
                n = <?= $tot['n'] ?> &nbsp;|&nbsp;
                &Sigma;X = <?= $tot['sum_x'] ?> &nbsp;|&nbsp;
                &Sigma;Y = <?= $tot['sum_y'] ?> &nbsp;|&nbsp;
                &Sigma;XY = <?= $tot['sum_xy'] ?> &nbsp;|&nbsp;
                &Sigma;X² = <?= $tot['sum_x2'] ?> &nbsp;|&nbsp;
                &Sigma;Y² = <?= $tot['sum_y2'] ?>
            </span>
        </div>

        <div class="table-responsive">
            <table class="tabel-distribusi tabel-korelasi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>X<br><small style="font-weight:500;color:var(--text-muted);"><?= htmlspecialchars($hk['nama_x']) ?></small></th>
                        <th>Y<br><small style="font-weight:500;color:var(--text-muted);"><?= htmlspecialchars($hk['nama_y']) ?></small></th>
                        <th>X &middot; Y</th>
                        <th>X²</th>
                        <th>Y²</th>
                        <th>Ŷ<br><small style="font-weight:500;color:var(--text-muted);">Prediksi</small></th>
                        <th>(Y &minus; Ȳ)²</th>
                        <th>(Y &minus; Ŷ)²</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hk['tabel_bantuan'] as $row): ?>
                        <tr>
                            <td><?= $row['no'] ?></td>
                            <td><strong><?= $row['x'] ?></strong></td>
                            <td><strong><?= $row['y'] ?></strong></td>
                            <td><?= $row['xy'] ?></td>
                            <td><?= $row['x2'] ?></td>
                            <td><?= $row['y2'] ?></td>
                            <td style="color:#1d4ed8;font-weight:600;"><?= $row['y_hat_str'] ?></td>
                            <td><?= $row['y_min_ybar_sq_str'] ?></td>
                            <td><?= $row['y_min_yhat_sq_str'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="row-total-dist">
                        <td>Jumlah (&Sigma;) <small style="font-weight:600;color:var(--text-muted);">(n = <?= $tot['n'] ?>)</small></td>
                        <td><?= $tot['sum_x'] ?></td>
                        <td><?= $tot['sum_y'] ?></td>
                        <td><?= $tot['sum_xy'] ?></td>
                        <td><?= $tot['sum_x2'] ?></td>
                        <td><?= $tot['sum_y2'] ?></td>
                        <td>&mdash;</td>
                        <td><?= $tot['sum_y_min_ybar_sq_str'] ?></td>
                        <td><?= $tot['sum_y_min_yhat_sq_str'] ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
