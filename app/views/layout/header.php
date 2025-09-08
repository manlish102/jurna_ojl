<?php
// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Harian OJL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/ojl-jurnal/assets/css/style.css">
    <style>
        /* Style tambahan untuk konsistensi */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body>
    <!-- Hanya tampilkan navbar jika user sudah login -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/ojl-jurnal">
                <i class="fas fa-book"></i> Jurnal OJL
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/ojl-jurnal/journal">
                            <i class="fas fa-list"></i> Jurnal Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/ojl-jurnal/journal/create">
                            <i class="fas fa-plus"></i> Tambah Jurnal
                        </a>
                    </li>
                    <?php if ($_SESSION['role'] === 'kepala_sekolah'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/ojl-jurnal/report">
                            <i class="fas fa-file-pdf"></i> Generate Laporan
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text mr-3">
                            <i class="fas fa-user"></i> 
                            <?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/ojl-jurnal/logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <div class="container-fluid">