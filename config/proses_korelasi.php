<?php
/**
 * File: config/proses_korelasi.php
 * Menangani modul Analisis Korelasi & Regresi Linear (variabel berpasangan X dan Y).
 */

require_once __DIR__ . '/helper.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

$default_dataset_korelasi = [
    [
        'nama' => 'Study_Hours_Per_Week',
        'data' => '17.6, 18.2, 17.8, 15.4, 14.0, 14.2, 14.0, 20.7, 18.0, 0.3, 18.3',
        'n'    => 11
    ],
    [
        'nama' => 'Stress_Level',
        'data' => '6, 5, 4, 4, 3, 2, 4, 5, 4, 1, 4',
        'n'    => 11
    ]
];

$contoh_30_hari_korelasi = [
    [
        'nama' => 'Durasi_Belajar_Menit',
        'data' => '45, 60, 55, 70, 80, 65, 90, 50, 75, 85, 95, 100, 60, 72, 88, 110, 105, 78, 82, 115, 120, 68, 74, 92, 98, 108, 112, 84, 125, 130',
        'n'    => 30
    ],
    [
        'nama' => 'Skor_Evaluasi_Harian',
        'data' => '58, 65, 62, 71, 76, 68, 82, 60, 74, 79, 85, 88, 64, 72, 80, 91, 89, 75, 78, 92, 95, 69, 73, 83, 86, 90, 91, 77, 96, 98',
        'n'    => 30
    ],
    [
        'nama' => 'Durasi_Tidur_Jam',
        'data' => '7.5, 7.2, 7.4, 7.0, 6.8, 7.1, 6.5, 7.6, 6.9, 6.6, 6.4, 6.2, 7.3, 7.0, 6.7, 6.0, 6.1, 6.8, 6.7, 5.9, 5.8, 7.1, 6.9, 6.5, 6.3, 6.1, 6.0, 6.7, 5.7, 5.5',
        'n'    => 30
    ]
];

if (empty($_SESSION['korelasi_dataset']) || !is_array($_SESSION['korelasi_dataset']) || count($_SESSION['korelasi_dataset']) < 2) {
    $_SESSION['korelasi_dataset'] = $default_dataset_korelasi;
}

$dataset_korelasi = $_SESSION['korelasi_dataset'];
$error_korelasi = null;
$info_korelasi = null;
$hasil_korelasi = null;

$python_cmd = cari_python_executable();
$script_path = BASE_PATH . DIRECTORY_SEPARATOR . 'python' . DIRECTORY_SEPARATOR . 'hitung_korelasi.py';

// Helper cari indeks default X dan Y dari dataset aktif
$pilih_default_xy = function (array $dataset): array {
    $names = array_column($dataset, 'nama');
    $x = in_array('Study_Hours_Per_Week', $names, true) ? 'Study_Hours_Per_Week' : $names[0];
    if (in_array('Stress_Level', $names, true) && $x !== 'Stress_Level') {
        $y = 'Stress_Level';
    } else {
        $y = ($names[1] !== $x) ? $names[1] : $names[0];
    }
    return [$x, $y];
};

[$selected_x, $selected_y] = $pilih_default_xy($dataset_korelasi);

$is_upload_excel = (
    ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' &&
    isset($_FILES['file_excel']) &&
    $_FILES['file_excel']['error'] === UPLOAD_ERR_OK &&
    !empty($_FILES['file_excel']['tmp_name'])
);

$action = $_POST['korelasi_action'] ?? '';

if ($is_upload_excel) {
    $nama_file_asli = $_FILES['file_excel']['name'];
    $tmp_path = $_FILES['file_excel']['tmp_name'];
    $ext = '.' . strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

    $command = "$python_cmd " . escapeshellarg($script_path)
        . " --excel " . escapeshellarg($tmp_path)
        . " " . escapeshellarg($ext)
        . " 2>&1";
    $output = shell_exec($command);

    if ($output === null) {
        $error_korelasi = "Gagal menjalankan script Python untuk membaca file Excel.";
    } else {
        $decoded = json_decode(trim($output), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['error'])) {
                $error_korelasi = $decoded['error'];
            } elseif (!empty($decoded['dataset']) && count($decoded['dataset']) >= 2) {
                $dataset_korelasi = $decoded['dataset'];
                $_SESSION['korelasi_dataset'] = $dataset_korelasi;
                [$selected_x, $selected_y] = $pilih_default_xy($dataset_korelasi);
                $info_korelasi = "Berhasil memuat " . count($dataset_korelasi) . " variabel numerik dari file: " . $nama_file_asli;
            }
        } else {
            $error_korelasi = "Output Python tidak valid: " . htmlspecialchars($output);
        }
    }
} elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $action === 'reset_default') {
    $dataset_korelasi = $default_dataset_korelasi;
    $_SESSION['korelasi_dataset'] = $dataset_korelasi;
    [$selected_x, $selected_y] = $pilih_default_xy($dataset_korelasi);
    $info_korelasi = "Dataset dikembalikan ke data default (Study_Hours_Per_Week & Stress_Level, n = 11).";
} elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $action === 'muat_30_hari') {
    $dataset_korelasi = $contoh_30_hari_korelasi;
    $_SESSION['korelasi_dataset'] = $dataset_korelasi;
    [$selected_x, $selected_y] = $pilih_default_xy($dataset_korelasi);
    $info_korelasi = "Dataset contoh 30 hari (3 variabel numerik, n = 30) berhasil dimuat.";
} elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['kolom_x'], $_POST['kolom_y'])) {
    $req_x = trim((string)$_POST['kolom_x']);
    $req_y = trim((string)$_POST['kolom_y']);
    $names = array_column($dataset_korelasi, 'nama');

    if (in_array($req_x, $names, true)) {
        $selected_x = $req_x;
    }
    if (in_array($req_y, $names, true)) {
        $selected_y = $req_y;
    }

    if ($selected_x === $selected_y) {
        $error_korelasi = "Variabel Bebas (X) dan Variabel Tak Bebas (Y) tidak boleh menggunakan kolom yang sama.";
    } else {
        // Perbarui nilai data jika pengguna mengedit langsung textarea X / Y
        if (isset($_POST['data_x'], $_POST['data_y'])) {
            $data_x_input = trim((string)$_POST['data_x']);
            $data_y_input = trim((string)$_POST['data_y']);
            foreach ($dataset_korelasi as &$col) {
                if ($col['nama'] === $selected_x && $data_x_input !== '') {
                    $col['data'] = $data_x_input;
                }
                if ($col['nama'] === $selected_y && $data_y_input !== '') {
                    $col['data'] = $data_y_input;
                }
            }
            unset($col);
            $_SESSION['korelasi_dataset'] = $dataset_korelasi;
        }
    }
}

// Ambil string data X & Y aktif berdasarkan pilihan dropdown
$data_x_str = '';
$data_y_str = '';
foreach ($dataset_korelasi as $col) {
    if ($col['nama'] === $selected_x) {
        $data_x_str = $col['data'];
    }
    if ($col['nama'] === $selected_y) {
        $data_y_str = $col['data'];
    }
}

// Jika ada override teks input yang error (misal tidak sama panjang), pertahankan agar user bisa memperbaiki
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $action === 'hitung' && isset($_POST['data_x'], $_POST['data_y'])) {
    $data_x_str = trim((string)$_POST['data_x']);
    $data_y_str = trim((string)$_POST['data_y']);
}

if ($error_korelasi === null && $selected_x !== $selected_y) {
    $payload = [
        'nama_x' => $selected_x,
        'nama_y' => $selected_y,
        'data_x' => $data_x_str,
        'data_y' => $data_y_str,
    ];
    $payload_b64 = base64_encode(json_encode($payload));
    $command = "$python_cmd " . escapeshellarg($script_path) . " --hitung " . escapeshellarg($payload_b64) . " 2>&1";
    $output = shell_exec($command);

    if ($output === null) {
        $error_korelasi = "Gagal menjalankan script Python untuk Analisis Korelasi.";
    } else {
        $decoded = json_decode(trim($output), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['error'])) {
                $error_korelasi = $decoded['error'];
            } else {
                $hasil_korelasi = $decoded;
            }
        } else {
            $error_korelasi = "Output Python tidak valid: " . htmlspecialchars($output);
        }
    }
}
