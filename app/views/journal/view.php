<?php include_once __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Jurnal Harian</h2>
        <a href="/ojl-jurnal/journal" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title"><?php echo $this->journalModel->jenis_kegiatan; ?></h5>
            <h6 class="card-subtitle mb-2 text-muted">Tanggal: <?php echo date('d M Y', strtotime($this->journalModel->tanggal)); ?></h6>
        </div>
        <div class="card-body">
            <h6 class="card-subtitle mb-2">Ditulis oleh: <?php echo $this->journalModel->full_name; ?></h6>
            <p class="card-text"><?php echo nl2br($this->journalModel->catatan_penting); ?></p>
            
            <div class="mt-4">
                <h6>Bukti Dukung:</h6>
                <div class="alert alert-info">
                    Fitur upload bukti dukung akan segera hadir.
                </div>
            </div>
        </div>
        <div class="card-footer">
            <small class="text-muted">Dibuat: <?php echo date('d M Y H:i', strtotime($this->journalModel->created_at)); ?></small>
            <?php if ($this->journalModel->created_at != $this->journalModel->updated_at): ?>
                <br>
                <small class="text-muted">Diupdate: <?php echo date('d M Y H:i', strtotime($this->journalModel->updated_at)); ?></small>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-3">
        <?php if ($_SESSION['user_id'] == $this->journalModel->user_id): ?>
            <a href="/ojl-jurnal/journal/edit/<?php echo $this->journalModel->id; ?>" class="btn btn-warning">Edit</a>
            <a href="/ojl-jurnal/journal/delete/<?php echo $this->journalModel->id; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jurnal ini?')">Hapus</a>
        <?php endif; ?>
    </div>
</div>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>