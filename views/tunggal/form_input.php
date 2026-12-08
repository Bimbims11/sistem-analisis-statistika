    <div class="card">
        <!-- Bagian Upload File Excel -->
        <div class="excel-upload-box">
            <div class="excel-upload-info">
                <strong>Import Data dari File Excel (<code>.xlsx</code> / <code>.csv</code>)</strong>
                <div class="hint" style="margin-top:2px;">
                    Setiap kolom berisi angka pada Excel akan otomatis dibaca sebagai <strong>1 Kelompok Data</strong> (baris pertama boleh berisi nama kelompok).
                </div>
            </div>
            <form method="POST" action="" enctype="multipart/form-data" class="excel-upload-form">
                <input type="file" name="file_excel" id="file_excel" accept=".xlsx,.csv" required class="input-file-excel">
                <button type="submit" class="btn-upload-excel">Upload &amp; Hitung Excel</button>
            </form>
        </div>

        <hr class="divider-line">

        <!-- Bagian Input Manual Kelompok Data -->
        <div class="section-title">
            <span>Input Manual Kelompok Data</span>
            <button type="button" class="btn-add-group" id="btnTambahKelompok">+ Tambah Kelompok Data</button>
        </div>

        <form method="POST" action="" id="formStatistik">
            <div id="daftarKelompokContainer">
                <?php foreach ($daftar_input as $idx => $klp): ?>
                    <div class="group-input-item">
                        <div class="group-input-header">
                            <input type="text" name="nama_kelompok[]" class="input-nama-kelompok" value="<?= htmlspecialchars($klp['nama']) ?>" placeholder="Nama Kelompok (misal: Kelompok <?= $idx + 1 ?>)" required>
                            <button type="button" class="btn-remove-group" title="Hapus Kelompok" <?= count($daftar_input) <= 1 ? 'style="display:none;"' : '' ?>>Hapus</button>
                        </div>
                        <textarea name="data_angka[]" required placeholder="Contoh: 70, 75, 80, 80, 85, 90, 95, 100"><?= htmlspecialchars($klp['data']) ?></textarea>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="form-actions">
                <div class="hint">Pisahkan angka dengan koma (<code>,</code>) atau spasi. Gunakan titik (<code>.</code>) untuk desimal.</div>
                <div class="btn-group">
                    <button type="button" class="btn-clear" id="btnBersihkan">Bersihkan Semua</button>
                    <button type="submit" class="btn-submit">Hitung Statistik</button>
                </div>
            </div>
        </form>
    </div>

    <?php if (!empty($info_excel_msg)): ?>
        <div class="success-box"><?= htmlspecialchars($info_excel_msg) ?></div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
        <div class="error"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>
