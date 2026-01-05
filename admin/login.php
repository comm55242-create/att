<?php
session_start();
if(isset($_SESSION['username'])){
    header('location:index.php');
    exit;
}

// Check for lockout
$lockoutRemaining = false;
if(isset($_COOKIE['lock'])){
    $remaining = (int)$_COOKIE['lock'] - time();
    if($remaining > 0){
        $lockoutRemaining = $remaining;
    }
}

// Get attempt count
$attempts = isset($_COOKIE['error']) ? (int)$_COOKIE['error'] : 0;
$attemptsLeft = 3 - $attempts;

// Error message
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <title>Login - Biometric Attendance</title>
    <link rel='stylesheet' href='../css/font-awesome/css/font-awesome.min.css'>
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html, body {
    height: 100%;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-container {
    width: 100%;
    max-width: 380px;
    padding: 20px;
}

.login-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 40px 35px;
    border-top: 4px solid #000;
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.login-header i {
    font-size: 48px;
    color: #000;
    margin-bottom: 15px;
}

.login-header h1 {
    font-size: 22px;
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.login-header p {
    color: #888;
    font-size: 13px;
}

.alert {
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 13px;
}

.alert-error {
    background: #ffebee;
    border: 1px solid #ffcdd2;
    color: #c62828;
}

.alert-warning {
    background: #fff8e1;
    border: 1px solid #ffecb3;
    color: #f57f17;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #555;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.input-wrapper {
    position: relative;
}

.input-wrapper i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

.form-group input[type="text"],
.form-group input[type="password"] {
    width: 100%;
    padding: 12px 12px 12px 38px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #000;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
}

.password-toggle:hover {
    color: #333;
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: #000;
    border: none;
    border-radius: 5px;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.btn-login:hover {
    background: #333;
}

.btn-login:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.lockout-timer {
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #c62828;
    margin: 15px 0;
    font-family: monospace;
}

.login-footer {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.login-footer p {
    color: #aaa;
    font-size: 11px;
}
</style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <i class="fa fa-fingerprint"></i>
            <h1>Biometric Attendance</h1>
            <p>Admin Portal</p>
        </div>

        <?php if($lockoutRemaining): ?>
            <div class="alert alert-error">
                <i class="fa fa-lock"></i> Account locked. Please wait.
            </div>
            <div class="lockout-timer" id="lockoutTimer">
                <?php 
                $mins = floor($lockoutRemaining / 60);
                $secs = $lockoutRemaining % 60;
                echo sprintf('%02d:%02d', $mins, $secs);
                ?>
            </div>
        <?php elseif($error): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php elseif($attempts > 0): ?>
            <div class="alert alert-warning">
                <?php echo $attemptsLeft; ?> attempt(s) remaining
            </div>
        <?php endif; ?>

        <form method='post' action='postfolder/loginpost.php'>
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <i class="fa fa-user"></i>
                    <input type="text" name="username" placeholder="Enter username" 
                           <?php if($lockoutRemaining) echo 'disabled'; ?> required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Enter password"
                           <?php if($lockoutRemaining) echo 'disabled'; ?> required>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login" <?php if($lockoutRemaining) echo 'disabled'; ?>>
                Sign In
            </button>
        </form>

        <div class="login-footer">
            <p>&copy; <?php echo date('Y'); ?> Biometric Attendance System</p>
        </div>
    </div>
</div>

<script src="../js/jq.js"></script>
<script>
$(document).ready(function() {
    // Password toggle
    $('#togglePassword').click(function() {
        var passwordField = $('#password');
        var icon = $(this).find('i');
        
        if (passwordField.attr('type') === 'password') {
            passwordField.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    <?php if($lockoutRemaining): ?>
    var lockoutSeconds = <?php echo $lockoutRemaining; ?>;
    var timer = setInterval(function() {
        lockoutSeconds--;
        if (lockoutSeconds <= 0) {
            clearInterval(timer);
            location.reload();
        } else {
            var mins = Math.floor(lockoutSeconds / 60);
            var secs = lockoutSeconds % 60;
            $('#lockoutTimer').text(
                String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0')
            );
        }
    }, 1000);
    <?php endif; ?>
});
</script>

</body>
</html>
