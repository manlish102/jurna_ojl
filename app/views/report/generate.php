<?php include_once __DIR__ . '/../layout/header.php'; ?>

<style>
    .report-container {
        padding: 20px;
    }
    
    .report-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 25px;
        margin-bottom: 25px;
    }
    
    .report-header {
        text-align: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .report-header h2 {
        color: #4facfe;
        margin-bottom: 10px;
    }
    
    .btn-generate {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-generate:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
        color: white;
        text-decoration: none;
    }
    
    .btn-generate i {
        margin-right: 8px;
    }
    
    .feature-list {
        list-style: none;
        padding: 0;
    }
    
    .feature-list li {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
    }
    
    .feature-list li:before {
        content: "✓";
        color: #28a745;
        font-weight: bold;
        margin-right: 10px;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 1px solid #90caf9;
        border-radius: 8px;
    }
    
    .preview-table {
        font-size: 14px;
    }
    
    .preview-table th {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .stat-box {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 24px;
        font-weight: bold;
        color: #4facfe;
    }
    
    .stat-label {
        font-size: 14px;
        color: #6c757d;
    }
</style>

<div class="container mt-4">
    <div class="report-container">
        <div class="report-header">
            <h2><i class="fas fa-file-pdf"></i> Generate Laporan Jurnal</h2>
            <p class="text-muted">Buat laporan PDF dari semua jurnal yang telah dibuat</p>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="report-card">
                    <h4><i class="fas fa-info-circle"></i> Informasi Laporan</h4>
                    <p>Laporan PDF yang dihasilkan akan berisi:</p>
                    
                    <ul class="feature-list">
                        <li>Data semua jurnal dari semua pengguna</li>
                        <li>Format tabel yang rapi dan profesional</li>
                        <li>Informasi tanggal pembuatan laporan</li>
                        <li>Nama pembuat laporan (Kepala Sekolah)</li>
                        <li>Periode waktu laporan</li>
                        <li>Desain yang cocok untuk dokumentasi resmi</li>
                    </ul>
                    
                    <div class="alert alert-info mt-4">
                        <strong><i class="fas fa-exclamation-circle"></i> Perhatian:</strong> 
                        Fitur ini hanya tersedia untuk Kepala Sekolah. Laporan yang dihasilkan 
                        dapat digunakan untuk keperluan dokumentasi dan evaluasi program OJL.
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="/ojl-jurnal/report/generate" class="btn btn-generate">
                            <i class="fas fa-download"></i> Generate PDF Report
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="report-card">
                    <h4><i class="fas fa-chart-bar"></i> Statistik</h4>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-number"><?php echo count($journals); ?></div>
                                <div class="stat-label">Total Jurnal</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-number">
                                    <?php 
                                    $uniqueUsers = [];
                                    foreach ($journals as $journal) {
                                        if (!in_array($journal['user_id'], $uniqueUsers)) {
                                            $uniqueUsers[] = $journal['user_id'];
                                        }
                                    }
                                    echo count($uniqueUsers);
                                    ?>
                                </div>
                                <div class="stat-label">Pengguna</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-box">
                        <div class="stat-number">
                            <?php
                            $today = date('Y-m-d');
                            $todayCount = 0;
                            foreach ($journals as $journal) {
                                if ($journal['tanggal'] == $today) {
                                    $todayCount++;
                                }
                            }
                            echo $todayCount;
                            ?>
                        </div>
                        <div class="stat-label">Jurnal Hari Ini</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-card mt-4">
            <h4><i class="fas fa-eye"></i> Preview Data Jurnal</h4>
            <p>Berikut adalah preview data yang akan dimasukkan dalam laporan PDF:</p>
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered preview-table">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis Kegiatan</th>
                            <th>Catatan Penting</th>
                            <th>Pembuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($journals) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach (array_slice($journals, 0, 5) as $journal): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo date('d M Y', strtotime($journal['tanggal'])); ?></td>
                                <td><?php echo $journal['jenis_kegiatan']; ?></td>
                                <td><?php echo substr($journal['catatan_penting'], 0, 50) . (strlen($journal['catatan_penting']) > 50 ? '...' : ''); ?></td>
                                <td><?php echo $journal['full_name']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (count($journals) > 5): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    <i class="fas fa-ellipsis-h"></i> 
                                    Masih ada <?php echo count($journals) - 5; ?> data lainnya...
                                </td>
                            </tr>
                            <?php endif; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada jurnal.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="alert alert-warning mt-3">
                <i class="fas fa-info-circle"></i> 
                <strong>Catatan:</strong> Hanya menampilkan 5 data teratas untuk preview. 
                Laporan PDF lengkap akan berisi semua <?php echo count($journals); ?> data jurnal.
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>