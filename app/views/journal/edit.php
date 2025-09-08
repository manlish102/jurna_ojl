<?php include_once __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-4">
    <h2>Edit Jurnal Harian</h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form action="/ojl-jurnal/journal/edit/<?php echo $this->journalModel->id; ?>" method="post">
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?php echo $this->journalModel->tanggal; ?>">
        </div>
        <div class="form-group">
            <label for="jenis_kegiatan">Jenis Kegiatan</label>
            <input type="text" class="form-control" id="jenis_kegiatan" name="jenis_kegiatan" required value="<?php echo $this->journalModel->jenis_kegiatan; ?>">
        </div>
        <div class="form-group">
            <label for="catatan_penting">Catatan Penting</label>
            <textarea class="form-control" id="catatan_penting" name="catatan_penting" rows="5" required><?php echo $this->journalModel->catatan_penting; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/ojl-jurnal/journal/view/<?php echo $this->journalModel->id; ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>