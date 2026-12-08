</div>

<?php if (($menu ?? 'tunggal') === 'kelompok'): ?>
    <?php if (!empty($daftar_hasil_kelompok)): ?>
    <script>
        window.DAFTAR_DATA_KELOMPOK = <?= json_encode($daftar_hasil_kelompok) ?>;
    </script>
    <?php endif; ?>
    <script src="assets/js/kelompok/kelompok.js?v=<?= asset_ver('assets/js/kelompok/kelompok.js') ?>"></script>
<?php elseif (($menu ?? 'tunggal') === 'korelasi'): ?>
    <script>
        window.KORELASI_DATASET = <?= json_encode($dataset_korelasi ?? []) ?>;
        <?php if (!empty($hasil_korelasi)): ?>
        window.DATA_KORELASI = <?= json_encode($hasil_korelasi) ?>;
        <?php endif; ?>
    </script>
    <script src="assets/js/korelasi/korelasi.js?v=<?= asset_ver('assets/js/korelasi/korelasi.js') ?>"></script>
<?php elseif (($menu ?? 'tunggal') === 'regresi'): ?>
    <script>
        window.REGRESI_DATASET = <?= json_encode($dataset_regresi ?? []) ?>;
        <?php if (!empty($hasil_regresi)): ?>
        window.DATA_REGRESI = <?= json_encode($hasil_regresi) ?>;
        <?php endif; ?>
    </script>
    <script src="assets/js/regresi/regresi.js?v=<?= asset_ver('assets/js/regresi/regresi.js') ?>"></script>
<?php else: ?>
    <?php if (!empty($daftar_hasil)): ?>
    <script>
        window.DAFTAR_KURVA = <?= json_encode(array_map(function($item) {
            return [
                'nama' => $item['nama_kelompok'],
                'skewVal' => $item['skewness']['nilai'],
                'skewTipe' => $item['skewness']['tipe'],
                'kurtVal' => $item['kurtosis']['nilai'],
                'kurtTipe' => $item['kurtosis']['tipe']
            ];
        }, $daftar_hasil)) ?>;
        window.DAFTAR_HASIL_LENGKAP = <?= json_encode($daftar_hasil) ?>;
    </script>
    <?php endif; ?>
    <script src="assets/js/tunggal/kurva.js?v=<?= asset_ver('assets/js/tunggal/kurva.js') ?>"></script>
    <script src="assets/js/tunggal/diagram.js?v=<?= asset_ver('assets/js/tunggal/diagram.js') ?>"></script>
<?php endif; ?>
</body>
</html>
