<?php include_once __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-4">
    <h2>Tambah Jurnal Harian</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form action="/ojl-jurnal/journal/create" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="form-group">
            <label for="jenis_kegiatan">Jenis Kegiatan</label>
            <input type="text" class="form-control" id="jenis_kegiatan" name="jenis_kegiatan" required>
        </div>
        <div class="form-group">
            <label for="catatan_penting">Catatan Penting</label>
            <textarea class="form-control" id="catatan_penting" name="catatan_penting" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="bukti">Bukti Dukung (Foto/PDF)</label>
            <input type="file" class="form-control-file" id="bukti" name="bukti[]" multiple>
            <small class="form-text text-muted">Anda dapat memilih multiple file (maksimum 5MB per file)</small>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="/ojl-jurnal/journal" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>