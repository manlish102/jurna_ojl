<?php
// Load configuration
require_once "app/config/database.php";

// Autoload classes
spl_autoload_register(function ($class_name) {
    $class_mapping = [
        'Database' => 'app/config/database.php',
        'User' => 'app/models/User.php',
        'Journal' => 'app/models/Journal.php',
        'JournalController' => 'app/controllers/JournalController.php',
        'AuthController' => 'app/controllers/AuthController.php',
        'ReportController' => 'app/controllers/ReportController.php' // TAMBAHKAN INI
    ];
    
    if (isset($class_mapping[$class_name])) {
        include_once $class_mapping[$class_name];
    } else {
        // Coba cari di folder models dan controllers
        if (file_exists('app/models/' . $class_name . '.php')) {
            include_once 'app/models/' . $class_name . '.php';
        } else if (file_exists('app/controllers/' . $class_name . '.php')) {
            include_once 'app/controllers/' . $class_name . '.php';
        }
    }
});

session_start();

// Simple routing
$request = strtok($_SERVER['REQUEST_URI'], '?');
$base_path = '/ojl-jurnal';

// Remove base path from request
if (strpos($request, $base_path) === 0) {
    $request = substr($request, strlen($base_path));
}

// Default to home if empty
if ($request === '') {
    $request = '/';
}

// Route the request
switch ($request) {
    case '/':
    case '/index.php':
        if (isset($_SESSION['user_id'])) {
            header("Location: $base_path/journal");
        } else {
            header("Location: $base_path/login");
        }
        exit();
        break;
        
    case '/login':
        require_once 'app/controllers/AuthController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new AuthController($db);
        $controller->login();
        break;
        
    case '/register':
        require_once 'app/controllers/AuthController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new AuthController($db);
        $controller->register();
        break;
        
    case '/logout':
        require_once 'app/controllers/AuthController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new AuthController($db);
        $controller->logout();
        break;
        
    case '/journal':
        require_once 'app/controllers/JournalController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new JournalController($db);
        $controller->index();
        break;
        
    case '/journal/create':
        require_once 'app/controllers/JournalController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new JournalController($db);
        $controller->create();
        break;
        
    case '/report': // TAMBAHKAN INI - HALAMAN REPORT
        require_once 'app/controllers/ReportController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new ReportController($db);
        $controller->generateReportPage();
        break;
        
    case '/report/generate': // TAMBAHKAN INI - GENERATE PDF
        require_once 'app/controllers/ReportController.php';
        $database = new Database();
        $db = $database->getConnection();
        $controller = new ReportController($db);
        $controller->generatePDF();
        break;
        
    default:
        // Check for journal view pattern
        if (preg_match('#^/journal/view/(\d+)$#', $request, $matches)) {
            require_once 'app/controllers/JournalController.php';
            $database = new Database();
            $db = $database->getConnection();
            $controller = new JournalController($db);
            $controller->view($matches[1]);
        } 
        // Check for journal edit pattern
        else if (preg_match('#^/journal/edit/(\d+)$#', $request, $matches)) {
            require_once 'app/controllers/JournalController.php';
            $database = new Database();
            $db = $database->getConnection();
            $controller = new JournalController($db);
            $controller->edit($matches[1]);
        }
        // Check for journal delete pattern
        else if (preg_match('#^/journal/delete/(\d+)$#', $request, $matches)) {
            require_once 'app/controllers/JournalController.php';
            $database = new Database();
            $db = $database->getConnection();
            $controller = new JournalController($db);
            $controller->delete($matches[1]);
        }
        // 404 for unknown routes
        else {
            http_response_code(404);
            echo "Halaman tidak ditemukan: " . $request;
        }
        break;
}
?>