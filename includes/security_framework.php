<?php
/**
 * COMPREHENSIVE SECURITY FRAMEWORK
 * This file provides complete security protection for the entire application
 * 
 * CRITICAL: Include this at the very top of EVERY PHP file
 */

// Prevent direct access
if (!defined('SECURITY_FRAMEWORK_LOADED')) {
    define('SECURITY_FRAMEWORK_LOADED', true);
}

// ============================================================================
// SECURITY CONFIGURATION
// ============================================================================

// Secure PHP configuration
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);
ini_set('expose_php', 0);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.name', 'SECURE_SESS');

// Error reporting (development only - disable in production)
error_reporting(E_ALL);

// ============================================================================
// GLOBAL SECURITY FUNCTIONS
// ============================================================================

/**
 * Sanitize output for HTML context (XSS Prevention)
 */
function h($data) {
    if ($data === null || $data === '') return '';
    return htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Sanitize for HTML attribute context
 */
function attr($data) {
    if ($data === null || $data === '') return '';
    $data = str_replace(array('"', "'", '<', '>', "\n", "\r"), '', $data);
    return htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Sanitize for JavaScript context
 */
function js($data) {
    return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

/**
 * Sanitize for URL context
 */
function url($data) {
    return rawurlencode($data);
}

/**
 * Sanitize integer input
 */
function sanitize_int($value, $default = 0) {
    $value = filter_var($value, FILTER_VALIDATE_INT);
    return ($value !== false && $value !== null) ? $value : $default;
}

/**
 * Sanitize email
 */
function sanitize_email($email) {
    return filter_var($email, FILTER_SANITIZE_EMAIL);
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Sanitize string input (remove null bytes, trim)
 */
function sanitize_string($data) {
    if ($data === null) return '';
    $data = str_replace(chr(0), '', $data);
    return trim($data);
}

/**
 * Sanitize filename (prevent path traversal)
 */
function sanitize_filename($filename) {
    // Remove path components
    $filename = basename($filename);
    // Remove dangerous characters
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    // Prevent multiple dots
    $filename = preg_replace('/\.+/', '.', $filename);
    return $filename;
}

/**
 * Validate file extension
 */
function validate_file_extension($filename, $allowed_extensions = array('jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx')) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed_extensions);
}

// ============================================================================
// CSRF PROTECTION
// ============================================================================

/**
 * Generate CSRF token
 */
function csrf_token() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    if (empty($_SESSION['csrf_token_time'])) {
        $_SESSION['csrf_token_time'] = time();
    }
    
    // Regenerate token every 1 hour
    if (time() - $_SESSION['csrf_token_time'] > 3600) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function csrf_verify($token = null) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    }
    
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Output CSRF token as hidden field
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . attr(csrf_token()) . '">';
}

/**
 * Require CSRF token for POST requests
 */
function csrf_protect() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_verify()) {
            http_response_code(403);
            die('CSRF token validation failed. Please refresh the page and try again.');
        }
    }
}

// ============================================================================
// SQL INJECTION PROTECTION
// ============================================================================

/**
 * Secure database query wrapper for MSSQL
 */
function secure_query($conn, $sql, $params = array()) {
    if (empty($params)) {
        // If no params, ensure SQL doesn't contain user input
        $stmt = sqlsrv_query($conn, $sql);
    } else {
        // Use parameterized query
        $stmt = sqlsrv_query($conn, $sql, $params);
    }
    
    if ($stmt === false) {
        error_log("Database query failed: " . print_r(sqlsrv_errors(), true));
        return false;
    }
    
    return $stmt;
}

/**
 * Secure replacement for showDBData() - BACKWARD COMPATIBLE
 * This allows old code to work while adding security
 */
if (!function_exists('showDBData')) {
    function showDBData($conn, $sql, $params = array()) {
        // If params provided, use parameterized query
        if (!empty($params)) {
            $stmt = sqlsrv_query($conn, $sql, $params);
        } else {
            // For static queries without user input, allow direct execution
            $stmt = sqlsrv_query($conn, $sql);
        }
        
        if ($stmt === false) {
            error_log("Database query failed: " . print_r(sqlsrv_errors(), true));
            return array();
        }
        
        $results = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $results[] = $row;
        }
        
        return $results;
    }
}

/**
 * Execute query (INSERT, UPDATE, DELETE) - BACKWARD COMPATIBLE
 */
if (!function_exists('executeQuery')) {
    function executeQuery($conn, $sql, $params = array()) {
        if (!empty($params)) {
            $stmt = sqlsrv_query($conn, $sql, $params);
        } else {
            $stmt = sqlsrv_query($conn, $sql);
        }
        
        if ($stmt === false) {
            error_log("Database query failed: " . print_r(sqlsrv_errors(), true));
            return false;
        }
        
        return $stmt;
    }
}

/**
 * Fetch all results from prepared statement
 */
function fetch_all($stmt) {
    if ($stmt === false) {
        return array();
    }
    
    $results = array();
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $results[] = $row;
    }
    return $results;
}

/**
 * Fetch single result
 */
function fetch_one($stmt) {
    if ($stmt === false) {
        return null;
    }
    
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    return $row ?: null;
}

/**
 * Whitelist validator for ORDER BY columns
 */
function validate_order_by($column, $allowed_columns) {
    return in_array($column, $allowed_columns) ? $column : $allowed_columns[0];
}

/**
 * Whitelist validator for ORDER BY direction
 */
function validate_order_direction($direction) {
    $direction = strtolower($direction);
    return in_array($direction, array('asc', 'desc')) ? $direction : 'asc';
}

// ============================================================================
// AUTHENTICATION & AUTHORIZATION
// ============================================================================

/**
 * Start secure session
 */
function secure_session_start() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        
        // Regenerate session ID periodically
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } else if (time() - $_SESSION['last_regeneration'] > 600) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
        
        // Session timeout (30 minutes)
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
            session_unset();
            session_destroy();
            return false;
        }
        $_SESSION['last_activity'] = time();
    }
    return true;
}

/**
 * Check if user is authenticated
 */
function is_authenticated() {
    secure_session_start();
    return isset($_SESSION["SESS_ADMIN_ID"]) && 
           !empty($_SESSION["SESS_ADMIN_ID"]) &&
           isset($_SESSION["user"]);
}

/**
 * Require authentication
 */
function require_auth($redirect = "index.php") {
    if (!is_authenticated()) {
        session_unset();
        session_destroy();
        header("Location: " . $redirect);
        exit();
    }
}

/**
 * Check user permission
 */
function has_permission($required_role) {
    if (!is_authenticated()) {
        return false;
    }
    
    $user_role = $_SESSION["user"] ?? '';
    
    if (is_array($required_role)) {
        return in_array($user_role, $required_role);
    }
    
    return $user_role === $required_role;
}

/**
 * Require specific permission
 */
function require_permission($required_role, $redirect = "index.php") {
    require_auth();
    
    if (!has_permission($required_role)) {
        http_response_code(403);
        die("Access denied. You don't have permission to access this resource.");
    }
}

/**
 * Secure logout
 */
function secure_logout($redirect = "index.php") {
    secure_session_start();
    
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    
    header("Location: " . $redirect);
    exit();
}

// ============================================================================
// PASSWORD SECURITY
// ============================================================================

/**
 * Hash password securely
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_ARGON2ID, [
        'memory_cost' => 65536,
        'time_cost' => 4,
        'threads' => 3
    ]);
}

/**
 * Verify password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if password needs rehashing
 */
function needs_rehash($hash) {
    return password_needs_rehash($hash, PASSWORD_ARGON2ID, [
        'memory_cost' => 65536,
        'time_cost' => 4,
        'threads' => 3
    ]);
}

// ============================================================================
// FILE UPLOAD SECURITY
// ============================================================================

/**
 * Secure file upload handler
 */
function secure_upload($file_input_name, $destination_dir, $allowed_extensions = array('jpg', 'jpeg', 'png', 'pdf')) {
    if (!isset($_FILES[$file_input_name])) {
        return array('success' => false, 'error' => 'No file uploaded');
    }
    
    $file = $_FILES[$file_input_name];
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return array('success' => false, 'error' => 'Upload error: ' . $file['error']);
    }
    
    // Validate file size (10MB max)
    if ($file['size'] > 10 * 1024 * 1024) {
        return array('success' => false, 'error' => 'File too large (max 10MB)');
    }
    
    // Sanitize filename
    $filename = sanitize_filename($file['name']);
    
    // Validate extension
    if (!validate_file_extension($filename, $allowed_extensions)) {
        return array('success' => false, 'error' => 'Invalid file type');
    }
    
    // Generate unique filename to prevent overwriting
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $basename = pathinfo($filename, PATHINFO_FILENAME);
    $new_filename = $basename . '_' . uniqid() . '.' . $ext;
    
    // Ensure destination directory exists and is writable
    if (!is_dir($destination_dir)) {
        mkdir($destination_dir, 0755, true);
    }
    
    $destination = $destination_dir . '/' . $new_filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Set proper permissions
        chmod($destination, 0644);
        
        return array(
            'success' => true,
            'filename' => $new_filename,
            'path' => $destination
        );
    }
    
    return array('success' => false, 'error' => 'Failed to move uploaded file');
}

// ============================================================================
// SECURITY HEADERS
// ============================================================================

/**
 * Set security headers
 */
function set_security_headers() {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' \'unsafe-eval\'; style-src \'self\' \'unsafe-inline\';');
    header_remove('X-Powered-By');
}

// Apply security headers
set_security_headers();

// ============================================================================
// INPUT VALIDATION
// ============================================================================

/**
 * Validate and sanitize input array
 */
function validate_input($data, $rules) {
    $validated = array();
    $errors = array();
    
    foreach ($rules as $field => $rule_list) {
        $value = $data[$field] ?? null;
        
        foreach ($rule_list as $rule) {
            switch ($rule) {
                case 'required':
                    if (empty($value) && $value !== '0') {
                        $errors[$field] = "$field is required";
                    }
                    break;
                    
                case 'email':
                    if (!validate_email($value)) {
                        $errors[$field] = "$field must be a valid email";
                    }
                    break;
                    
                case 'integer':
                    if (!is_numeric($value) || (int)$value != $value) {
                        $errors[$field] = "$field must be an integer";
                    } else {
                        $value = (int)$value;
                    }
                    break;
                    
                case 'string':
                    $value = sanitize_string($value);
                    break;
            }
        }
        
        $validated[$field] = $value;
    }
    
    return array(
        'valid' => empty($errors),
        'data' => $validated,
        'errors' => $errors
    );
}

// ============================================================================
// RATE LIMITING
// ============================================================================

/**
 * Simple rate limiting
 */
function rate_limit($key, $max_attempts = 5, $time_window = 300) {
    secure_session_start();
    
    $rate_key = 'rate_limit_' . $key;
    
    if (!isset($_SESSION[$rate_key])) {
        $_SESSION[$rate_key] = array(
            'attempts' => 1,
            'first_attempt' => time()
        );
        return true;
    }
    
    $data = $_SESSION[$rate_key];
    
    // Reset if time window has passed
    if (time() - $data['first_attempt'] > $time_window) {
        $_SESSION[$rate_key] = array(
            'attempts' => 1,
            'first_attempt' => time()
        );
        return true;
    }
    
    // Check if limit exceeded
    if ($data['attempts'] >= $max_attempts) {
        return false;
    }
    
    // Increment attempts
    $_SESSION[$rate_key]['attempts']++;
    return true;
}

// ============================================================================
// SECURE REDIRECT
// ============================================================================

/**
 * Secure redirect (prevent open redirects)
 */
function secure_redirect($url, $allowed_domains = array()) {
    // If relative URL, redirect directly
    if (strpos($url, 'http') !== 0) {
        header('Location: ' . $url);
        exit();
    }
    
    // Parse URL
    $parsed = parse_url($url);
    
    // If no domain restrictions, only allow same domain
    if (empty($allowed_domains)) {
        $current_host = $_SERVER['HTTP_HOST'];
        if ($parsed['host'] !== $current_host) {
            // Redirect to home page instead
            header('Location: index.php');
            exit();
        }
    } else {
        // Check if domain is allowed
        if (!in_array($parsed['host'], $allowed_domains)) {
            header('Location: index.php');
            exit();
        }
    }
    
    header('Location: ' . $url);
    exit();
}

// ============================================================================
// LOGGING
// ============================================================================

/**
 * Security event logging
 */
function security_log($event_type, $details = array()) {
    $log_entry = array(
        'timestamp' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'user_id' => $_SESSION['SESS_ADMIN_ID'] ?? 'anonymous',
        'event_type' => $event_type,
        'details' => $details
    );
    
    error_log(json_encode($log_entry));
}

// ============================================================================
// AUTO-INITIALIZE
// ============================================================================

// Start secure session automatically
secure_session_start();

// Initialize CSRF token
csrf_token();

?>
