<?php include_once __DIR__ . '/../layout/header.php'; ?>

<style>
    .register-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .register-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        overflow: hidden;
    }
    
    .register-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        text-align: center;
        padding: 30px 20px;
    }
    
    .register-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 28px;
    }
    
    .register-header p {
        margin: 10px 0 0;
        opacity: 0.9;
        font-size: 14px;
    }
    
    .register-body {
        padding: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-control {
        border: 2px solid #e1e5ee;
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    }
    
    .btn-register {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        border-radius: 8px;
        padding: 12px;
        color: white;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }
    
    .register-links {
        text-align: center;
        margin-top: 20px;
    }
    
    .register-links a {
        color: #4facfe;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .register-links a:hover {
        color: #2c7bd9;
        text-decoration: underline;
    }
    
    .alert {
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 20px;
    }
    
    .password-strength {
        margin-top: 5px;
        font-size: 12px;
    }
    
    .strength-weak { color: #dc3545; }
    .strength-medium { color: #fd7e14; }
    .strength-strong { color: #28a745; }
</style>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
            <h2>Daftar Akun Baru</h2>
            <p>Jurnal Harian OJL - Pembelajaran Mendalam</p>
        </div>
        
        <div class="register-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> 
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> 
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="/ojl-jurnal/register" id="registerForm">
                <div class="form-group">
                    <label for="full_name">Nama Lengkap</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           placeholder="Masukkan nama lengkap" required 
                           value="<?php echo htmlspecialchars($formData['full_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" 
                           placeholder="Pilih username" required 
                           value="<?php echo htmlspecialchars($formData['username']); ?>">
                    <small class="form-text text-muted">Username harus unik dan tidak boleh mengandung spasi</small>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Buat password" required minlength="6">
                    <div class="password-strength" id="passwordStrength"></div>
                    <small class="form-text text-muted">Password minimal 6 karakter</small>
                </div>
                
                <div class="form-group">
                    <label for="role">Peran (Role)</label>
                    <select class="form-control" id="role" name="role" required>
                        <option value="guru" <?php echo $formData['role'] === 'guru' ? 'selected' : ''; ?>>Guru</option>
                        <option value="kepala_sekolah" <?php echo $formData['role'] === 'kepala_sekolah' ? 'selected' : ''; ?>>Kepala Sekolah</option>
                    </select>
                    <small class="form-text text-muted">Pilih peran sesuai dengan posisi Anda</small>
                </div>
                
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </form>
            
            <div class="register-links">
                <p>Sudah punya akun? <a href="/ojl-jurnal/login">Login di sini</a></p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const strengthText = document.getElementById('passwordStrength');
    
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = '';
        let strengthClass = '';
        
        if (password.length === 0) {
            strength = '';
        } else if (password.length < 6) {
            strength = 'Lemah';
            strengthClass = 'strength-weak';
        } else if (password.length < 10) {
            strength = 'Sedang';
            strengthClass = 'strength-medium';
        } else {
            strength = 'Kuat';
            strengthClass = 'strength-strong';
        }
        
        strengthText.textContent = strength;
        strengthText.className = 'password-strength ' + strengthClass;
    });
    
    // Validasi form
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        
        if (password.length < 6) {
            e.preventDefault();
            alert('Password harus minimal 6 karakter');
        }
    });
});
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>