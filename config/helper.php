<?php
/**
 * File: config/helper.php
 * Fungsi pembantu bersama untuk seluruh modul aplikasi statistik.
 */

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

if (!function_exists('cari_python_executable')) {
    function cari_python_executable(): string {
        $kandidat = [
            'C:\\laragon\\bin\\python\\python-3.10\\python.exe',
            'C:\\Python312\\python.exe',
            'C:\\Python311\\python.exe',
            'C:\\Python310\\python.exe',
            'C:\\Python39\\python.exe',
        ];
        foreach ($kandidat as $path) {
            if (file_exists($path)) {
                return '"' . $path . '"';
            }
        }
        return 'python';
    }
}

if (!function_exists('asset_ver')) {
    function asset_ver(string $relative_path): int {
        $full = BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($relative_path, '/'));
        return @filemtime($full) ?: time();
    }
}
