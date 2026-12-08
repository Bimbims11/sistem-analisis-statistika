        <div class="card">
            <div class="section-title">
                <span>Ringkasan Data &mdash; <span style="color:var(--primary);"><?= htmlspecialchars($hasil['nama_kelompok']) ?></span></span>
            </div>
            <div class="summary-strip">
                <div class="summary-item">
                    <div class="lbl">Jumlah Data (n)</div>
                    <div class="val"><?= $hasil['n'] ?></div>
                </div>
                <div class="summary-item">
                    <div class="lbl">Total (&Sigma;x)</div>
                    <div class="val"><?= $hasil['total'] ?></div>
                </div>
                <div class="summary-item">
                    <div class="lbl">Nilai Minimum</div>
                    <div class="val"><?= $hasil['range']['min'] ?></div>
                </div>
                <div class="summary-item">
                    <div class="lbl">Nilai Maksimum</div>
                    <div class="val"><?= $hasil['range']['max'] ?></div>
                </div>
            </div>
            <div class="data-chips-box">
                <strong>Data Terurut:</strong>
                <?php foreach ($hasil['data_urut'] as $d): ?>
                    <span class="chip"><?= $d ?></span>
                <?php endforeach; ?>
            </div>
        </div>
