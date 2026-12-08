    <div class="card">
        <!-- Bagian Upload File Excel / CSV -->
        <div class="excel-upload-box">
            <div class="excel-upload-info">
                <strong>Import Dataset Berpasangan dari Excel / CSV (<code>.xlsx</code> / <code>.csv</code>)</strong>
                <div class="hint" style="margin-top:3px;">
                    Kolom numerik pada file akan dimuat ke dropdown <strong>Variabel X</strong> dan <strong>Variabel Y</strong> secara berpasangan (baris per baris).
                </div>
            </div>
            <form method="POST" action="index.php?menu=korelasi" enctype="multipart/form-data" class="excel-upload-form">
                <input type="hidden" name="menu" value="korelasi">
                <input type="file" name="file_excel" id="file_excel_korelasi" accept=".xlsx,.csv" required class="input-file-excel">
                <button type="submit" class="btn-upload-excel">Upload &amp; Muat Variabel</button>
            </form>
        </div>

        <hr class="divider-line">

        <!-- Bagian Pemilihan Variabel X & Y dan Input/Edit Data Berpasangan -->
        <div class="section-title">
            <span>Pemilihan Variabel Berpasangan (X &amp; Y)</span>
            <div class="korelasi-preset-bar">
                <form method="POST" action="index.php?menu=korelasi" style="display:inline;">
                    <input type="hidden" name="menu" value="korelasi">
                    <input type="hidden" name="korelasi_action" value="reset_default">
                    <button type="submit" class="btn-preset-korelasi">Reset Default (n=11)</button>
                </form>
                <form method="POST" action="index.php?menu=korelasi" style="display:inline;">
                    <input type="hidden" name="menu" value="korelasi">
                    <input type="hidden" name="korelasi_action" value="muat_30_hari">
                    <button type="submit" class="btn-preset-korelasi btn-preset-alt">Muat Contoh 30 Hari (n=30)</button>
                </form>
            </div>
        </div>

        <form method="POST" action="index.php?menu=korelasi" id="formKorelasi">
            <input type="hidden" name="menu" value="korelasi">
            <input type="hidden" name="korelasi_action" value="hitung">

            <div class="korelasi-selector-row">
                <div class="korelasi-var-box">
                    <label for="kolom_x">Variabel Bebas / Predictor (X):</label>
                    <select name="kolom_x" id="kolom_x" class="input-select-opt korelasi-select">
                        <?php foreach ($dataset_korelasi as $col): ?>
                            <?php $nama = $col['nama']; ?>
                            <option value="<?= htmlspecialchars($nama) ?>"
                                <?= $nama === $selected_x ? 'selected' : '' ?>
                                <?= $nama === $selected_y ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($nama) ?><?= $nama === $selected_y ? ' (Dipilih sebagai Y)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="korelasi-swap-wrap">
                    <button type="button" id="btnTukarXY" class="btn-swap-xy" title="Tukar Variabel X dan Y">
                        Tukar X &harr; Y
                    </button>
                </div>

                <div class="korelasi-var-box">
                    <label for="kolom_y">Variabel Tak Bebas / Respons (Y):</label>
                    <select name="kolom_y" id="kolom_y" class="input-select-opt korelasi-select">
                        <?php foreach ($dataset_korelasi as $col): ?>
                            <?php $nama = $col['nama']; ?>
                            <option value="<?= htmlspecialchars($nama) ?>"
                                <?= $nama === $selected_y ? 'selected' : '' ?>
                                <?= $nama === $selected_x ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($nama) ?><?= $nama === $selected_x ? ' (Dipilih sebagai X)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="korelasi-paired-inputs">
                <div class="group-input-item" style="margin-bottom:0;">
                    <div class="group-input-header">
                        <strong class="korelasi-input-title">Data X: <span id="labelVarX" style="color:var(--primary);"><?= htmlspecialchars($selected_x) ?></span></strong>
                        <span class="mini-pill" id="countBadgeX">n = 0</span>
                    </div>
                    <textarea name="data_x" id="data_x" required placeholder="Contoh: 17.6, 18.2, 17.8, ..."><?= htmlspecialchars($data_x_str) ?></textarea>
                </div>

                <div class="group-input-item" style="margin-bottom:0;">
                    <div class="group-input-header">
                        <strong class="korelasi-input-title">Data Y: <span id="labelVarY" style="color:#0f766e;"><?= htmlspecialchars($selected_y) ?></span></strong>
                        <span class="mini-pill" id="countBadgeY">n = 0</span>
                    </div>
                    <textarea name="data_y" id="data_y" required placeholder="Contoh: 6, 5, 4, ..."><?= htmlspecialchars($data_y_str) ?></textarea>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 14px;">
                <div class="hint" id="pairStatusHint">
                    Pastikan jumlah nilai X dan Y sama (berpasangan). Pisahkan angka dengan koma (<code>,</code>) atau spasi; gunakan titik (<code>.</code>) untuk desimal.
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-submit">Hitung Analisis Korelasi</button>
                </div>
            </div>
        </form>
    </div>

    <?php if (!empty($info_korelasi)): ?>
        <div class="success-box"><?= htmlspecialchars($info_korelasi) ?></div>
    <?php endif; ?>

    <?php if (!empty($error_korelasi)): ?>
        <div class="error"><?= htmlspecialchars($error_korelasi) ?></div>
    <?php endif; ?>
