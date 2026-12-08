<?php
/**
 * File: config/proses_kelompok.php
 * Menangani pemanggilan script Python untuk Data Berkelompok (input manual multi-kelompok & upload Excel .xlsx/.csv).
 */

require_once __DIR__ . '/helper.php';

$default_kelompok_raw = [
    [
        'nama' => 'Stress_Level',
        'data' => '1, 2, 3, 4, 4, 4, 4, 4, 5, 5, 6'
    ],
    [
        'nama' => 'Study_Hours_Per_Week',
        'data' => '0.3, 14.0, 14.0, 14.2, 15.4, 17.6, 17.8, 18.0, 18.2, 18.3, 20.7'
    ]
];

$daftar_input_kelompok = $default_kelompok_raw;
$daftar_hasil_kelompok = [];
$desil_pilihan = max(1, min(9, (int)($_POST['desil_i'] ?? 9)));
$persentil_pilihan = max(1, min(99, (int)($_POST['persentil_i'] ?? 90)));

$k_mode_raw = trim((string)($_POST['k_mode'] ?? 'auto'));
$k_mode = in_array($k_mode_raw, ['auto', 'floor', 'ceil'], true) ? $k_mode_raw : 'auto';

$k_manual_input = trim((string)($_POST['k_manual'] ?? ''));
$k_manual = (ctype_digit($k_manual_input) && (int)$k_manual_input >= 2) ? (int)$k_manual_input : null;

$error_kelompok = null;
$info_excel_kelompok = null;

$python_cmd = cari_python_executable();
$script_path = BASE_PATH . DIRECTORY_SEPARATOR . 'python' . DIRECTORY_SEPARATOR . 'hitung_kelompok.py';

$is_upload_excel = (
    ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' &&
    isset($_FILES['file_excel']) &&
    $_FILES['file_excel']['error'] === UPLOAD_ERR_OK &&
    !empty($_FILES['file_excel']['tmp_name'])
);

if ($is_upload_excel) {
    $nama_file_asli = $_FILES['file_excel']['name'];
    $tmp_path = $_FILES['file_excel']['tmp_name'];
    $ext = '.' . strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));
    $k_arg = $k_manual !== null ? (string)$k_manual : '0';

    $command = "$python_cmd " . escapeshellarg($script_path)
        . " --excel " . escapeshellarg($tmp_path)
        . " " . escapeshellarg($ext)
        . " " . escapeshellarg((string)$desil_pilihan)
        . " " . escapeshellarg((string)$persentil_pilihan)
        . " " . escapeshellarg($k_mode)
        . " " . escapeshellarg($k_arg)
        . " 2>&1";
    $output = shell_exec($command);

    if ($output === null) {
        $error_kelompok = "Gagal menjalankan script Python untuk membaca file Excel.";
    } else {
        $decoded = json_decode(trim($output), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['error'])) {
                $error_kelompok = $decoded['error'];
            } elseif (!empty($decoded['kelompok'])) {
                $daftar_hasil_kelompok = $decoded['kelompok'];
                if (!empty($decoded['input_kelompok'])) {
                    $daftar_input_kelompok = $decoded['input_kelompok'];
                }
                $info_excel_kelompok = "Berhasil memuat " . count($daftar_hasil_kelompok) . " kelompok data dari file Excel: " . $nama_file_asli . " dan otomatis membentuk kelas interval & frekuensi.";
            }
        } else {
            $error_kelompok = "Output Python tidak valid: " . htmlspecialchars($output);
        }
    }
} else {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['data_angka']) && is_array($_POST['data_angka'])) {
        $daftar_input_kelompok = [];
        $nama_arr = $_POST['nama_kelompok'] ?? [];
        $data_arr = $_POST['data_angka'] ?? [];
        foreach ($data_arr as $idx => $isi_data) {
            $nama = trim($nama_arr[$idx] ?? '') ?: 'Kelompok ' . ($idx + 1);
            $daftar_input_kelompok[] = [
                'nama' => $nama,
                'data' => trim($isi_data)
            ];
        }
    }

    $payload = [
        'kelompok' => $daftar_input_kelompok,
        'desil_i' => $desil_pilihan,
        'persentil_i' => $persentil_pilihan,
        'k_mode' => $k_mode,
        'k_manual' => $k_manual
    ];
    $payload_b64 = base64_encode(json_encode($payload));
    $command = "$python_cmd " . escapeshellarg($script_path) . " --multi " . escapeshellarg($payload_b64) . " 2>&1";
    $output = shell_exec($command);

    if ($output === null) {
        $error_kelompok = "Gagal menjalankan script Python. Pastikan fungsi shell_exec aktif di PHP.";
    } else {
        $decoded = json_decode(trim($output), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['error'])) {
                $error_kelompok = $decoded['error'];
            } elseif (!empty($decoded['kelompok'])) {
                $daftar_hasil_kelompok = $decoded['kelompok'];
            }
        } else {
            $error_kelompok = "Output Python tidak valid: " . htmlspecialchars($output);
        }
    }
}
