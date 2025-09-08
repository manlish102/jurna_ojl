<?php
class AuthController {
    private $userModel;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($db);
    }

    public function login() {
        // Jika user sudah login, redirect ke halaman journal
        if (isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/journal");
            exit();
        }

        $error = '';
        if ($_POST) {
            $this->userModel->username = $_POST['username'];
            $this->userModel->password = $_POST['password'];

            if ($this->userModel->login()) {
                $_SESSION['user_id'] = $this->userModel->id;
                $_SESSION['username'] = $this->userModel->username;
                $_SESSION['role'] = $this->userModel->role;
                $_SESSION['full_name'] = $this->userModel->full_name;
                
                header("Location: /ojl-jurnal/journal");
                exit();
            } else {
                $error = "Username atau password salah.";
            }
        }

        // Perbaikan path - gunakan absolute path dari root
        include_once __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        // Jika user sudah login, redirect ke halaman journal
        if (isset($_SESSION['user_id'])) {
            header("Location: /ojl-jurnal/journal");
            exit();
        }

        $error = '';
        $success = '';
        
        // Pertahankan nilai form jika ada error
        $formData = [
            'full_name' => '',
            'username' => '',
            'role' => 'guru'
        ];
        
        if ($_POST) {
            // Simpan nilai form untuk ditampilkan kembali
            $formData = [
                'full_name' => $_POST['full_name'],
                'username' => $_POST['username'],
                'role' => $_POST['role']
            ];
            
            $this->userModel->username = $_POST['username'];
            $this->userModel->password = $_POST['password'];
            $this->userModel->role = $_POST['role'];
            $this->userModel->full_name = $_POST['full_name'];

            // Validasi input
            if (empty($_POST['full_name']) || empty($_POST['username']) || empty($_POST['password'])) {
                $error = "Semua field harus diisi.";
            } elseif (strlen($_POST['password']) < 6) {
                $error = "Password harus minimal 6 karakter.";
            } else {
                if ($this->userModel->create()) {
                    $success = "Pendaftaran berhasil. Silakan login.";
                    // Reset form data setelah berhasil
                    $formData = [
                        'full_name' => '',
                        'username' => '',
                        'role' => 'guru'
                    ];
                } else {
                    $error = "Pendaftaran gagal. Username '{$_POST['username']}' sudah digunakan.";
                }
            }
        }

        // Perbaikan path - gunakan absolute path dari root
        include_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: /ojl-jurnal/login");
        exit();
    }
}
?>