<?php
class JournalController {
    private $journalModel;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->journalModel = new Journal($db);
    }

    public function index() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $role = $_SESSION['role'];
        
        $stmt = $this->journalModel->readAll($user_id, $role);
        $journals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Perbaikan path
        include_once __DIR__ . '/../views/journal/index.php';
    }

    public function create() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        $error = '';
        $success = '';
        
        if ($_POST) {
            $this->journalModel->user_id = $_SESSION['user_id'];
            $this->journalModel->tanggal = $_POST['tanggal'];
            $this->journalModel->jenis_kegiatan = $_POST['jenis_kegiatan'];
            $this->journalModel->catatan_penting = $_POST['catatan_penting'];

            $journal_id = $this->journalModel->create();

            if ($journal_id) {
                $success = "Jurnal berhasil disimpan.";
                
                // Redirect to view page after successful creation
                header("Location: /ojl-jurnal/journal/view/" . $journal_id);
                exit();
            } else {
                $error = "Terjadi kesalahan saat menyimpan jurnal.";
            }
        }

        // Perbaikan path
        include_once __DIR__ . '/../views/journal/create.php';
    }

    public function view($id) {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        $this->journalModel->id = $id;
        $this->journalModel->readOne();

        // Check if user has permission to view this journal
        if ($_SESSION['role'] === 'guru' && $this->journalModel->user_id !== $_SESSION['user_id']) {
            header("Location: /ojl-jurnal/journal");
            exit();
        }

        // Perbaikan path
        include_once __DIR__ . '/../views/journal/view.php';
    }

    public function edit($id) {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        $this->journalModel->id = $id;
        $this->journalModel->readOne();

        // Check if user has permission to edit this journal
        if ($this->journalModel->user_id !== $_SESSION['user_id']) {
            header("Location: /ojl-jurnal/journal");
            exit();
        }

        $error = '';
        $success = '';
        
        if ($_POST) {
            $this->journalModel->tanggal = $_POST['tanggal'];
            $this->journalModel->jenis_kegiatan = $_POST['jenis_kegiatan'];
            $this->journalModel->catatan_penting = $_POST['catatan_penting'];

            if ($this->journalModel->update()) {
                $success = "Jurnal berhasil diperbarui.";
                header("Location: /ojl-jurnal/journal/view/" . $id);
                exit();
            } else {
                $error = "Terjadi kesalahan saat memperbarui jurnal.";
            }
        }

        // Perbaikan path
        include_once __DIR__ . '/../views/journal/edit.php';
    }

    public function delete($id) {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/login");
            exit();
        }

        $this->journalModel->id = $id;
        $this->journalModel->readOne();

        // Check if user has permission to delete this journal
        if ($this->journalModel->user_id !== $_SESSION['user_id']) {
            header("Location: /ojl-jurnal/journal");
            exit();
        }

        if ($this->journalModel->delete()) {
            $_SESSION['success'] = "Jurnal berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Terjadi kesalahan saat menghapus jurnal.";
        }

        header("Location: /ojl-jurnal/journal");
        exit();
    }
}
?>