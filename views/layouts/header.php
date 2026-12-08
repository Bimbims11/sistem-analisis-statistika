<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Statistik (PHP + Python)</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= asset_ver('assets/css/style.css') ?>">
</head>
<body>
<div class="container">
    <div class="app-header">
        <div class="app-header-top">
            <div class="app-header-brand">
                <h1>Sistem Perhitungan Statistik Data</h1>
                <p>
                    <?php if (($menu ?? 'tunggal') === 'kelompok'): ?>
                        Perhitungan 11 Parameter Statistik Data Berkelompok (Distribusi Frekuensi) + Visualisasi Histogram &amp; Kurva
                    <?php elseif (($menu ?? 'tunggal') === 'korelasi'): ?>
                        Analisis Korelasi Pearson, Regresi Linear (Metode Kuadrat Terkecil), Determinasi &amp; Diagram Pencar
                    <?php elseif (($menu ?? 'tunggal') === 'regresi'): ?>
                        Analisis Regresi Linear Sederhana (Metode Kuadrat Terkecil), Ramalan, Uji-t, Interval Konfidensi &amp; Residual
                    <?php else: ?>
                        Perhitungan 11 Parameter Statistik Data Tunggal + Visualisasi Diagram &amp; Kurva Interaktif
                    <?php endif; ?>
                </p>
            </div>
            <nav class="main-nav" aria-label="Menu Jenis Data">
                <a href="index.php?menu=tunggal" class="nav-tab <?= ($menu ?? 'tunggal') === 'tunggal' ? 'active' : '' ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <circle cx="4" cy="6" r="1.2" fill="currentColor"></circle>
                        <circle cx="4" cy="12" r="1.2" fill="currentColor"></circle>
                        <circle cx="4" cy="18" r="1.2" fill="currentColor"></circle>
                    </svg>
                    <span>Data Tunggal</span>
                </a>
                <a href="index.php?menu=kelompok" class="nav-tab <?= ($menu ?? 'tunggal') === 'kelompok' ? 'active' : '' ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="12" width="4" height="8" rx="1"></rect>
                        <rect x="10" y="7" width="4" height="13" rx="1"></rect>
                        <rect x="17" y="4" width="4" height="16" rx="1"></rect>
                    </svg>
                    <span>Data Berkelompok</span>
                </a>
                <a href="index.php?menu=korelasi" class="nav-tab <?= ($menu ?? 'tunggal') === 'korelasi' ? 'active' : '' ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="4 19 4 5"></polyline>
                        <polyline points="4 19 20 19"></polyline>
                        <line x1="6" y1="16" x2="19" y2="7"></line>
                        <circle cx="9" cy="12" r="1.3" fill="currentColor"></circle>
                        <circle cx="14" cy="12" r="1.3" fill="currentColor"></circle>
                        <circle cx="16" cy="8" r="1.3" fill="currentColor"></circle>
                    </svg>
                    <span>Analisis Korelasi</span>
                </a>
                <a href="index.php?menu=regresi" class="nav-tab <?= ($menu ?? 'tunggal') === 'regresi' ? 'active' : '' ?>">
                    <svg class="nav-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="4 19 4 5"></polyline>
                        <polyline points="4 19 20 19"></polyline>
                        <line x1="5" y1="17" x2="20" y2="6"></line>
                        <circle cx="8" cy="12" r="1.2" fill="currentColor"></circle>
                        <circle cx="13" cy="14" r="1.2" fill="currentColor"></circle>
                        <circle cx="17" cy="7" r="1.2" fill="currentColor"></circle>
                    </svg>
                    <span>Analisis Regresi</span>
                </a>
            </nav>
        </div>
    </div>
