<?php
/**
 * ============================================================
 * Authentication Helper Class
 * ============================================================
 * 
 * This file provides secure authentication functions.
 * Currently commented out - uncomment when database tables are ready.
 * 
 * REQUIREMENTS:
 * 1. Run the SQL script: sql/create_security_tables.sql
 * 2. Update config.php with your database credentials
 * 3. Uncomment the code below
 * 
 * ============================================================
 */

// Uncomment these lines when ready:
// require_once __DIR__ . '/config.php';
// require_once __DIR__ . '/database.php';

/**
 * Authentication Class
 * Handles secure login with password hashing
 */
class Auth {
    
    /**
     * Hash a password using bcrypt
     * @param string $password Plain text password
     * @return string Hashed password
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Verify password against hash
     * @param string $password Plain text password
     * @param string $hash Stored hash
     * @return bool
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Check if user is logged in
     * @return bool
     */
    public static function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Get current logged in user
     * @return array|null
     */
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'full_name' => $_SESSION['full_name'] ?? null,
            'role' => $_SESSION['role'] ?? null
        ];
    }
    
    /**
     * Check if user is locked out
     * @return int|false Remaining seconds or false
     */
    public static function isLockedOut() {
        if (isset($_COOKIE['lock'])) {
            $remaining = (int)$_COOKIE['lock'] - time();
            return $remaining > 0 ? $remaining : false;
        }
        return false;
    }
    
    /**
     * Get failed attempt count
     * @return int
     */
    public static function getAttemptCount() {
        return isset($_COOKIE['error']) ? (int)$_COOKIE['error'] : 0;
    }
    
    /**
     * Increment failed login attempts
     */
    public static function incrementAttempts() {
        $attempts = self::getAttemptCount() + 1;
        $maxAttempts = defined('MAX_LOGIN_ATTEMPTS') ? MAX_LOGIN_ATTEMPTS : 3;
        $lockoutDuration = defined('LOCKOUT_DURATION') ? LOCKOUT_DURATION : 180;
        
        if ($attempts >= $maxAttempts) {
            setcookie('lock', time() + $lockoutDuration, time() + $lockoutDuration, '/bio/');
            setcookie('error', 0, time() - 1, '/bio/');
        } else {
            setcookie('error', $attempts, time() + $lockoutDuration, '/bio/');
        }
    }
    
    /**
     * Clear login attempts
     */
    public static function clearAttempts() {
        setcookie('error', 0, time() - 1, '/bio/');
        setcookie('lock', 0, time() - 1, '/bio/');
    }
    
    /**
     * Logout current user
     */
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        self::clearAttempts();
    }
    
    // ============================================================
    // DATABASE-BASED AUTHENTICATION (Uncomment when DB is ready)
    // ============================================================
    
    /*
    private static $db;
    
    private static function getDb() {
        if (self::$db === null) {
            self::$db = Database::getConnection('att2014');
        }
        return self::$db;
    }
    
    public static function login($username, $password) {
        $db = self::getDb();
        
        $stmt = $db->prepare("SELECT id, username, password_hash, full_name, role, status 
                              FROM admin_users WHERE username = ?");
        $stmt->execute([htmlspecialchars($username)]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['status'] !== 'active') {
                return ['error' => 'inactive'];
            }
            return $user;
        }
        
        return false;
    }
    
    public static function createUser($username, $password, $fullName, $role = 'user') {
        $db = self::getDb();
        $passwordHash = self::hashPassword($password);
        
        $stmt = $db->prepare("INSERT INTO admin_users (username, password_hash, full_name, role, status, created_at) 
                              VALUES (?, ?, ?, ?, 'active', GETDATE())");
        return $stmt->execute([$username, $passwordHash, $fullName, $role]);
    }
    */
}

?>
