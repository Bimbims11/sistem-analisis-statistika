<?php
/**
 * File Utama: index.php
 * Router utama aplikasi untuk menu Data Tunggal maupun Data Berkelompok.
 */

require_once __DIR__ . '/config/helper.php';

$menu_raw = $_GET['menu'] ?? $_POST['menu'] ?? 'tunggal';
$menu = in_array($menu_raw, ['tunggal', 'kelompok', 'korelasi', 'regresi'], true) ? $menu_raw : 'tunggal';

if ($menu === 'kelompok') {
    require_once __DIR__ . '/config/proses_kelompok.php';
} elseif ($menu === 'korelasi') {
    require_once __DIR__ . '/config/proses_korelasi.php';
} elseif ($menu === 'regresi') {
    require_once __DIR__ . '/config/proses_regresi.php';
} else {
    require_once __DIR__ . '/config/proses_tunggal.php';
}

include __DIR__ . '/views/layouts/header.php';

if ($menu === 'kelompok') {
    include __DIR__ . '/views/kelompok/form_input.php';

    if (!empty($daftar_hasil_kelompok)) {
        include __DIR__ . '/views/kelompok/perbandingan_kelompok.php';

        foreach ($daftar_hasil_kelompok as $g_idx => $hasil_kelompok) {
            $is_hidden = ($g_idx > 0) ? 'style="display:none;"' : '';
            echo '<div class="kelompok-panel" data-group-panel="' . $g_idx . '" ' . $is_hidden . '>';
            include __DIR__ . '/views/kelompok/tabel_distribusi.php';
            include __DIR__ . '/views/kelompok/kartu_statistik.php';
            include __DIR__ . '/views/kelompok/visualisasi.php';
            echo '</div>';
        }
    }
} elseif ($menu === 'korelasi') {
    include __DIR__ . '/views/korelasi/form_input.php';

    if (!empty($hasil_korelasi)) {
        include __DIR__ . '/views/korelasi/tabel_bantuan.php';
        include __DIR__ . '/views/korelasi/kartu_hasil.php';
        include __DIR__ . '/views/korelasi/visualisasi.php';
    }
} elseif ($menu === 'regresi') {
    include __DIR__ . '/views/regresi/form_input.php';

    if (!empty($hasil_regresi)) {
        include __DIR__ . '/views/regresi/tabel_bantuan.php';
        include __DIR__ . '/views/regresi/kartu_koefisien.php';
        include __DIR__ . '/views/regresi/titik_dan_ramalan.php';
        include __DIR__ . '/views/regresi/inferensi.php';
        include __DIR__ . '/views/regresi/visualisasi.php';
    }
} else {
    include __DIR__ . '/views/tunggal/form_input.php';

    if (!empty($daftar_hasil)) {
        include __DIR__ . '/views/tunggal/perbandingan_kelompok.php';

        foreach ($daftar_hasil as $g_idx => $hasil) {
            $is_hidden = ($g_idx > 0) ? 'style="display:none;"' : '';
            echo '<div class="kelompok-panel" data-group-panel="' . $g_idx . '" ' . $is_hidden . '>';
            include __DIR__ . '/views/tunggal/ringkasan_data.php';
            include __DIR__ . '/views/tunggal/kartu_statistik.php';
            include __DIR__ . '/views/tunggal/diagram_statistik.php';
            include __DIR__ . '/views/tunggal/kurva_statistik.php';
            include __DIR__ . '/views/tunggal/tabel_zscore.php';
            echo '</div>';
        }
    }
}

include __DIR__ . '/views/layouts/footer.php';
