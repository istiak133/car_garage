<?php
// Database configuration for GARAJ system
// Save this as: C:\xampp\htdocs\garaj\config\database.php

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'garaj2');
define('DB_CHARSET', 'utf8mb4');

// Create PDO connection
function getDatabaseConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        die("Database connection failed. Please check your configuration.");
    }
}

// Test connection function
function testDatabaseConnection() {
    try {
        $pdo = getDatabaseConnection();
        return [
            'success' => true,
            'message' => 'Connected to ' . DB_NAME . ' database successfully!'
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Connection failed: ' . $e->getMessage()
        ];
    }
}

// Common database functions
class Database {
    private static $connection = null;
    
    public static function getConnection() {
        if (self::$connection === null) {
            self::$connection = getDatabaseConnection();
        }
        return self::$connection;
    }
    
    // Execute a prepared statement and return results
    public static function query($sql, $params = []) {
        $pdo = self::getConnection();
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            throw new Exception("Database query error: " . $e->getMessage());
        }
        return $stmt;
    }
    
    // Get single row
    public static function getRow($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->fetch();
    }
    
    // Get all rows
    public static function getRows($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }
    
    // Insert and return last insert ID
    public static function insert($sql, $params = []) {
        $stmt = self::query($sql, $params);
        $lastInsertId = self::getConnection()->lastInsertId();
        if ($lastInsertId) {
            error_log("Insert successful, ID: " . $lastInsertId);
        } else {
            error_log("Insert failed, no ID returned.");
        }
        return $lastInsertId;
    }
    
    // Update/Delete and return affected rows
    public static function execute($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }
}

// Session management
function startSecureSession() {
    if (session_status() == PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        session_start();
    }
}

// Security functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateBangladeshPhone($phone) {
    // Validates Bangladesh phone format: +8801XXXXXXXXX or 01XXXXXXXXX
    return preg_match('/^(\+8801|01)[3-9]\d{8}$/', $phone);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Password functions
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Check if user is logged in
function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    startSecureSession();
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Display success/error messages
function displayMessage() {
    startSecureSession();
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
}

function setSuccessMessage($message) {
    startSecureSession();
    $_SESSION['success_message'] = $message;
}

function setErrorMessage($message) {
    startSecureSession();
    $_SESSION['error_message'] = $message;
}

?>


<?php
// Test connection (remove after testing)
$result = testDatabaseConnection();
echo $result['message'];
?>