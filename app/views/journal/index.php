<?php include_once __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Jurnal Harian</h2>
        <a href="/ojl-jurnal/journal/create" class="btn btn-primary">Tambah Jurnal</a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis Kegiatan</th>
                    <th>Catatan Penting</th>
                    <th>Pembuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($journals) > 0): ?>
                    <?php foreach ($journals as $journal): ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($journal['tanggal'])); ?></td>
                        <td><?php echo $journal['jenis_kegiatan']; ?></td>
                        <td><?php echo strlen($journal['catatan_penting']) > 100 ? substr($journal['catatan_penting'], 0, 100) . '...' : $journal['catatan_penting']; ?></td>
                        <td><?php echo $journal['full_name']; ?></td>
                        <td>
                            <a href="/ojl-jurnal/journal/view/<?php echo $journal['id']; ?>" class="btn btn-sm btn-info">Lihat</a>
                            <?php if ($_SESSION['user_id'] == $journal['user_id'] || $_SESSION['role'] === 'kepala_sekolah'): ?>
                            <a href="/ojl-jurnal/journal/edit/<?php echo $journal['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <?php endif; ?>
                            <?php if ($_SESSION['user_id'] == $journal['user_id']): ?>
                            <a href="/ojl-jurnal/journal/delete/<?php echo $journal['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jurnal ini?')">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada jurnal.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>