    <div class="card">
        <!-- Bagian Upload File Excel / CSV -->
        <div class="excel-upload-box">
            <div class="excel-upload-info">
                <strong>Import Dataset Berpasangan dari Excel / CSV (<code>.xlsx</code> / <code>.csv</code>)</strong>
                <div class="hint" style="margin-top:3px;">
                    Kolom numerik pada file akan dimuat ke dropdown <strong>Variabel Bebas (X)</strong> dan <strong>Variabel Terikat (Y)</strong> secara berpasangan (baris per baris).
                </div>
            </div>
            <form method="POST" action="index.php?menu=regresi" enctype="multipart/form-data" class="excel-upload-form">
                <input type="hidden" name="menu" value="regresi">
                <input type="file" name="file_excel" id="file_excel_regresi" accept=".xlsx,.csv" required class="input-file-excel">
                <button type="submit" class="btn-upload-excel">Upload &amp; Muat Variabel</button>
            </form>
        </div>

        <hr class="divider-line">

        <!-- Keterangan Singkat Jenis Regresi & Preset -->
        <div class="section-title">
            <span>Input &amp; Pemilihan Variabel Regresi Linear Sederhana (RLS)</span>
            <div class="korelasi-preset-bar">
                <form method="POST" action="index.php?menu=regresi" style="display:inline;">
                    <input type="hidden" name="menu" value="regresi">
                    <input type="hidden" name="regresi_action" value="reset_default">
                    <button type="submit" class="btn-preset-korelasi">Reset Default (n=11)</button>
                </form>
                <form method="POST" action="index.php?menu=regresi" style="display:inline;">
                    <input type="hidden" name="menu" value="regresi">
                    <input type="hidden" name="regresi_action" value="muat_30_hari">
                    <button type="submit" class="btn-preset-korelasi btn-preset-alt">Muat Contoh 30 Hari (n=30)</button>
                </form>
            </div>
        </div>

        <div class="regresi-info-banner">
            <span class="mini-pill mini-pill-active" style="font-weight:700;">Metode: Regresi Linear Sederhana (RLS)</span>
            <span>
                Memodelkan hubungan linear antara <strong>1 Variabel Bebas / Independen (X)</strong> dan <strong>1 Variabel Terikat / Dependen (Y)</strong>
                menggunakan <strong>Metode Kuadrat Terkecil</strong> (<em>Ordinary Least Squares</em>) dengan bentuk persamaan <code>Ŷ = a + bX</code>.
            </span>
        </div>

        <form method="POST" action="index.php?menu=regresi" id="formRegresi">
            <input type="hidden" name="menu" value="regresi">
            <input type="hidden" name="regresi_action" value="hitung">
            <input type="hidden" name="alpha_konfidensi" id="hiddenAlphaKonfidensi" value="<?= htmlspecialchars($alpha_konfidensi) ?>">
            <input type="hidden" name="theta2_0" id="hiddenTheta20" value="<?= htmlspecialchars((string)$theta2_0) ?>">

            <div class="korelasi-selector-row">
                <div class="korelasi-var-box">
                    <label for="regresi_kolom_x">
                        Variabel Bebas / Independen (<span style="color:var(--primary);">X</span>):
                        <span class="regresi-role-tag role-x">Predictor / Sebab</span>
                    </label>
                    <select name="kolom_x" id="regresi_kolom_x" class="input-select-opt korelasi-select">
                        <?php foreach ($dataset_regresi as $col): ?>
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
                    <button type="button" id="btnRegresiTukarXY" class="btn-swap-xy" title="Tukar Variabel X dan Y">
                        Tukar X &harr; Y
                    </button>
                </div>

                <div class="korelasi-var-box">
                    <label for="regresi_kolom_y">
                        Variabel Terikat / Dependen (<span style="color:#0f766e;">Y</span>):
                        <span class="regresi-role-tag role-y">Respons / Akibat</span>
                    </label>
                    <select name="kolom_y" id="regresi_kolom_y" class="input-select-opt korelasi-select">
                        <?php foreach ($dataset_regresi as $col): ?>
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
                        <strong class="korelasi-input-title">
                            Variabel Independen (X): <span id="regLabelVarX" style="color:var(--primary);"><?= htmlspecialchars($selected_x) ?></span>
                        </strong>
                        <span class="mini-pill" id="regCountBadgeX">n = 0</span>
                    </div>
                    <textarea name="data_x" id="reg_data_x" required placeholder="Contoh: 17.6, 18.2, 17.8, ..."><?= htmlspecialchars($data_x_str) ?></textarea>
                </div>

                <div class="group-input-item" style="margin-bottom:0;">
                    <div class="group-input-header">
                        <strong class="korelasi-input-title">
                            Variabel Dependen (Y): <span id="regLabelVarY" style="color:#0f766e;"><?= htmlspecialchars($selected_y) ?></span>
                        </strong>
                        <span class="mini-pill" id="regCountBadgeY">n = 0</span>
                    </div>
                    <textarea name="data_y" id="reg_data_y" required placeholder="Contoh: 6, 5, 4, ..."><?= htmlspecialchars($data_y_str) ?></textarea>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 14px;">
                <div class="hint" id="regPairStatusHint">
                    Pastikan jumlah nilai X dan Y sama (berpasangan). Pisahkan angka dengan koma (<code>,</code>) atau spasi; gunakan titik (<code>.</code>) untuk desimal.
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-submit" id="btnSubmitRegresi">Hitung Analisis Regresi</button>
                </div>
            </div>
        </form>
    </div>

    <?php if (!empty($info_regresi)): ?>
        <div class="success-box"><?= htmlspecialchars($info_regresi) ?></div>
    <?php endif; ?>

    <?php if (!empty($error_regresi)): ?>
        <div class="error"><?= htmlspecialchars($error_regresi) ?></div>
    <?php endif; ?>
