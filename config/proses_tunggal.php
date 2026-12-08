<?php
/**
 * File: config/proses_tunggal.php
 * Menangani pemanggilan script Python untuk Data Tunggal (input manual & upload file Excel .xlsx / .csv).
 */

require_once __DIR__ . '/helper.php';

$default_kelompok = [
    [
        'nama' => 'Kelompok 1 (Kelas A)',
        'data' => '70, 75, 80, 80, 85, 90, 95, 100'
    ],
    [
        'nama' => 'Kelompok 2 (Kelas B)',
        'data' => '60, 65, 70, 72, 75, 75, 80, 85'
    ]
];

$daftar_input = $default_kelompok;
$daftar_hasil = [];
$hasil = null;
$error_msg = null;
$info_excel_msg = null;

$python_cmd = cari_python_executable();
$script_path = BASE_PATH . DIRECTORY_SEPARATOR . 'python' . DIRECTORY_SEPARATOR . 'hitung_tunggal.py';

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

    $command = "$python_cmd " . escapeshellarg($script_path) . " --excel " . escapeshellarg($tmp_path) . " " . escapeshellarg($ext) . " 2>&1";
    $output = shell_exec($command);

    if ($output === null) {
        $error_msg = "Gagal menjalankan script Python untuk membaca file Excel.";
    } else {
        $decoded = json_decode(trim($output), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['error'])) {
                $error_msg = $decoded['error'];
            } elseif (isset($decoded['kelompok']) && !empty($decoded['kelompok'])) {
                $daftar_hasil = $decoded['kelompok'];
                $hasil = $daftar_hasil[0];
                if (!empty($decoded['input_kelompok'])) {
                    $daftar_input = $decoded['input_kelompok'];
                }
                $info_excel_msg = "Berhasil memuat " . count($daftar_hasil) . " kelompok data dari file Excel: " . $nama_file_asli;
            }
        } else {
            $error_msg = "Output Python tidak valid: " . htmlspecialchars($output);
        }
    }
} else {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['data_angka']) && is_array($_POST['data_angka'])) {
        $daftar_input = [];
        $nama_arr = $_POST['nama_kelompok'] ?? [];
        $data_arr = $_POST['data_angka'] ?? [];
        foreach ($data_arr as $idx => $isi_data) {
            $nama = trim($nama_arr[$idx] ?? '') ?: 'Kelompok ' . ($idx + 1);
            $daftar_input[] = [
                'nama' => $nama,
                'data' => trim($isi_data)
            ];
        }
    }

    $payload_b64 = base64_encode(json_encode($daftar_input));
    $command = "$python_cmd " . escapeshellarg($script_path) . " --multi " . escapeshellarg($payload_b64) . " 2>&1";
    $output = shell_exec($command);

    if ($output === null) {
        $error_msg = "Gagal menjalankan script Python. Pastikan fungsi shell_exec aktif di PHP.";
    } else {
        $decoded = json_decode(trim($output), true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['error'])) {
                $error_msg = $decoded['error'];
            } elseif (isset($decoded['kelompok']) && !empty($decoded['kelompok'])) {
                $daftar_hasil = $decoded['kelompok'];
                $hasil = $daftar_hasil[0];
            }
        } else {
            $error_msg = "Output Python tidak valid: " . htmlspecialchars($output);
        }
    }
}
