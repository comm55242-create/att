<?php
session_start();

// Original hardcoded login (kept for now - will be replaced with database auth)
$validUsername = "admin";
$validPassword = "ADMIN";

if(!isset($_POST['username']) || !isset($_POST['password'])){
    header('location:../login.php?error=Please enter credentials');
    exit;
}

$username = htmlspecialchars(trim($_POST['username']));
$password = $_POST['password'];

// Check if locked out
if(isset($_COOKIE['lock']) && (int)$_COOKIE['lock'] > time()){
    header('location:../login.php?error=Account is locked');
    exit;
}

// Validate credentials
if($username === $validUsername && $password === $validPassword){
    // Success - clear attempts and set session
    setcookie('error', 0, time() - 1, '/bio/');
    setcookie('lock', 0, time() - 1, '/bio/');
    
    $_SESSION['username'] = $username;
    $_SESSION['full_name'] = 'Administrator';
    $_SESSION['role'] = 'admin';
    $_SESSION['login_time'] = time();
    
    header('location:../index.php');
    exit;
} else {
    // Failed - increment attempts
    $attempts = isset($_COOKIE['error']) ? (int)$_COOKIE['error'] + 1 : 1;
    $maxAttempts = 3;
    $lockoutDuration = 180; // 3 minutes
    
    if($attempts >= $maxAttempts){
        setcookie('lock', time() + $lockoutDuration, time() + $lockoutDuration, '/bio/');
        setcookie('error', 0, time() - 1, '/bio/');
        header('location:../login.php?error=Too many attempts. Locked for 3 minutes.');
    } else {
        setcookie('error', $attempts, time() + $lockoutDuration, '/bio/');
        header('location:../login.php?error=Invalid username or password');
    }
    exit;
}

// ============================================================
// DATABASE-BASED AUTHENTICATION (Uncomment when ready)
// ============================================================
/*
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/database.php';

if(Auth::isLockedOut()){
    header('location:../login.php?error=Account is locked');
    exit;
}

$db = Database::getConnection('att2014');
$stmt = $db->prepare("SELECT id, username, password_hash, full_name, role, status FROM admin_users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if($user && password_verify($password, $user['password_hash'])){
    if($user['status'] !== 'active'){
        header('location:../login.php?error=Account is inactive');
        exit;
    }
    
    Auth::clearAttempts();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login_time'] = time();
    
    // Log successful login
    $logStmt = $db->prepare("INSERT INTO login_logs (user_id, username, ip_address, user_agent, status) VALUES (?, ?, ?, ?, 'success')");
    $logStmt->execute([$user['id'], $username, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
    
    // Update last login
    $updateStmt = $db->prepare("UPDATE admin_users SET last_login = GETDATE() WHERE id = ?");
    $updateStmt->execute([$user['id']]);
    
    header('location:../index.php');
} else {
    Auth::incrementAttempts();
    
    // Log failed attempt
    $logStmt = $db->prepare("INSERT INTO login_logs (user_id, username, ip_address, user_agent, status) VALUES (NULL, ?, ?, ?, 'failed')");
    $logStmt->execute([$username, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
    
    header('location:../login.php?error=Invalid username or password');
}
*/
?>
