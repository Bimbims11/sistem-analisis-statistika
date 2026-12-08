    <div class="card">
        <!-- Bagian Upload File Excel -->
        <div class="excel-upload-box">
            <div class="excel-upload-info">
                <strong>Import Data Berkelompok dari File Excel (<code>.xlsx</code> / <code>.csv</code>)</strong>
                <div class="hint" style="margin-top:3px;">
                    Setiap kolom berisi angka pada Excel otomatis dibaca sebagai <strong>1 Kelompok Data</strong>, lalu dihitung <strong>kelas interval &amp; frekuensinya</strong> secara otomatis.
                </div>
            </div>
            <form method="POST" action="index.php?menu=kelompok" enctype="multipart/form-data" class="excel-upload-form">
                <input type="hidden" name="menu" value="kelompok">
                <input type="hidden" name="desil_i" value="<?= (int)$desil_pilihan ?>">
                <input type="hidden" name="persentil_i" value="<?= (int)$persentil_pilihan ?>">
                <input type="hidden" name="k_mode" value="<?= htmlspecialchars($k_mode) ?>">
                <input type="hidden" name="k_manual" value="<?= htmlspecialchars($k_manual_input) ?>">
                <input type="file" name="file_excel" id="file_excel_kelompok" accept=".xlsx,.csv" required class="input-file-excel">
                <button type="submit" class="btn-upload-excel">Upload &amp; Hitung Excel</button>
            </form>
        </div>

        <hr class="divider-line">

        <!-- Bagian Input Manual Kelompok Data -->
        <div class="section-title">
            <span>Input Manual Data Berkelompok</span>
            <button type="button" class="btn-add-group" id="btnTambahKelompokData">+ Tambah Kelompok Data</button>
        </div>

        <form method="POST" action="index.php?menu=kelompok" id="formStatistikKelompok">
            <input type="hidden" name="menu" value="kelompok">

            <div id="daftarKelompokContainerKlp">
                <?php foreach ($daftar_input_kelompok as $idx => $klp): ?>
                    <div class="group-input-item">
                        <div class="group-input-header">
                            <input type="text" name="nama_kelompok[]" class="input-nama-kelompok" value="<?= htmlspecialchars($klp['nama']) ?>" placeholder="Nama Kelompok (misal: Kelompok <?= $idx + 1 ?>)" required>
                            <button type="button" class="btn-remove-group" title="Hapus Kelompok" <?= count($daftar_input_kelompok) <= 1 ? 'style="display:none;"' : '' ?>>Hapus</button>
                        </div>
                        <textarea name="data_angka[]" required placeholder="Contoh: 1, 2, 3, 4, 4, 4, 4, 4, 5, 5, 6"><?= htmlspecialchars($klp['data']) ?></textarea>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="kelompok-options-row">
                <div class="opt-field">
                    <label for="k_mode">Pembulatan K:</label>
                    <select name="k_mode" id="k_mode" class="input-select-opt">
                        <option value="auto" <?= $k_mode === 'auto' ? 'selected' : '' ?>>Otomatis (Bulat: Atas / Desimal: Bawah)</option>
                        <option value="floor" <?= $k_mode === 'floor' ? 'selected' : '' ?>>Pembulatan Bawah &mdash; floor(K)</option>
                        <option value="ceil" <?= $k_mode === 'ceil' ? 'selected' : '' ?>>Pembulatan Atas &mdash; ceil(K)</option>
                    </select>
                </div>
                <div class="opt-field">
                    <label for="k_manual">K Manual:</label>
                    <input type="number" name="k_manual" id="k_manual" class="input-opt-num" min="2" max="20" value="<?= htmlspecialchars($k_manual_input) ?>" placeholder="Otomatis" style="width:110px;">
                </div>
                <div class="opt-field">
                    <label for="desil_i">Desil (Dᵢ):</label>
                    <select name="desil_i" id="desil_i" class="input-select-opt">
                        <?php for ($i = 1; $i <= 9; $i++): ?>
                            <option value="<?= $i ?>" <?= $desil_pilihan === $i ? 'selected' : '' ?>>D<?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="opt-field">
                    <label for="persentil_i">Persentil (Pᵢ):</label>
                    <input type="number" name="persentil_i" id="persentil_i" class="input-opt-num" min="1" max="99" value="<?= (int)$persentil_pilihan ?>" style="width:82px;">
                </div>
            </div>

            <div class="form-actions" style="margin-top: 14px;">
                <div class="hint">
                    Pisahkan angka dengan koma (<code>,</code>) atau spasi. Gunakan titik (<code>.</code>) untuk desimal.
                </div>
                <div class="btn-group">
                    <button type="button" class="btn-clear" id="btnBersihkanKlp">Bersihkan Semua</button>
                    <button type="submit" class="btn-submit">Hitung Data Berkelompok</button>
                </div>
            </div>
        </form>
    </div>

    <?php if (!empty($info_excel_kelompok)): ?>
        <div class="success-box"><?= htmlspecialchars($info_excel_kelompok) ?></div>
    <?php endif; ?>

    <?php if (!empty($error_kelompok)): ?>
        <div class="error"><?= htmlspecialchars($error_kelompok) ?></div>
    <?php endif; ?>
