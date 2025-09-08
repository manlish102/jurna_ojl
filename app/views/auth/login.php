<?php include_once __DIR__ . '/../layout/header.php'; ?>

<style>
    .login-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .login-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        overflow: hidden;
    }
    
    .login-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        text-align: center;
        padding: 30px 20px;
    }
    
    .login-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 28px;
    }
    
    .login-header p {
        margin: 10px 0 0;
        opacity: 0.9;
        font-size: 14px;
    }
    
    .login-body {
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
    
    .btn-login {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        border-radius: 8px;
        padding: 12px;
        color: white;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }
    
    .login-links {
        text-align: center;
        margin-top: 20px;
    }
    
    .login-links a {
        color: #4facfe;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .login-links a:hover {
        color: #2c7bd9;
        text-decoration: underline;
    }
    
    .alert {
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 20px;
    }
    
    .logo-container {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .logo {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .logo i {
        font-size: 40px;
        color: #4facfe;
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    
    .input-icon .form-control {
        padding-left: 45px;
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-book"></i>
                </div>
            </div>
            <h2>Jurnal OJL</h2>
            <p>Pembelajaran Mendalam - Masuk ke Akun Anda</p>
        </div>
        
        <div class="login-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> 
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="/ojl-jurnal/login">
                <div class="form-group input-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" id="username" name="username" 
                           placeholder="Username" required>
                </div>
                
                <div class="form-group input-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Password" required>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            
            <div class="login-links">
                <p>Belum punya akun? <a href="/ojl-jurnal/register">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome untuk ikon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>