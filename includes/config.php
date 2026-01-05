<?php
/**
 * ============================================================
 * Biometric Attendance System - Configuration File
 * ============================================================
 * 
 * INSTRUCTIONS:
 * 1. Copy this file and rename to config.php
 * 2. Update the credentials below with your actual values
 * 3. Keep this file secure and never commit to version control
 * 
 * ============================================================
 */

// ============================================================
// DATABASE CONFIGURATION - Primary Server (192.168.0.23)
// ============================================================
// define('DB_PRIMARY_HOST', '192.168.0.23\SQLEXPRESS');
// define('DB_PRIMARY_NAME', 'att2000SQL1');
// define('DB_PRIMARY_USER', 'your_username_here');
// define('DB_PRIMARY_PASS', 'your_password_here');

// ============================================================
// DATABASE CONFIGURATION - Backup Database
// ============================================================
// define('DB_BACKUP_HOST', '192.168.0.23\SQLEXPRESS');
// define('DB_BACKUP_NAME', 'att2000SQL23');
// define('DB_BACKUP_USER', 'your_username_here');
// define('DB_BACKUP_PASS', 'your_password_here');

// ============================================================
// DATABASE CONFIGURATION - CrossChex Server (192.168.0.20)
// ============================================================
// define('DB_CROSSCHEX_HOST', '192.168.0.20');
// define('DB_CROSSCHEX_NAME', 'CrossChex_Att');
// define('DB_CROSSCHEX_USER', 'your_username_here');
// define('DB_CROSSCHEX_PASS', 'your_password_here');

// ============================================================
// DATABASE CONFIGURATION - Att2014 (Admin Data)
// ============================================================
// define('DB_ATT2014_HOST', '192.168.0.20');
// define('DB_ATT2014_NAME', 'Att2014');
// define('DB_ATT2014_USER', 'your_username_here');
// define('DB_ATT2014_PASS', 'your_password_here');

// ============================================================
// ORACLE DATABASE CONFIGURATION (For future integration)
// ============================================================
// define('ORACLE_HOST', 'your_oracle_host');
// define('ORACLE_PORT', '1521');
// define('ORACLE_SID', 'your_sid_or_service_name');
// define('ORACLE_USER', 'your_username_here');
// define('ORACLE_PASS', 'your_password_here');

// ============================================================
// SECURITY SETTINGS
// ============================================================
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_HASH_COST', 12);
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 3);
define('LOCKOUT_DURATION', 180); // 3 minutes

// ============================================================
// APPLICATION SETTINGS
// ============================================================
define('APP_TIMEZONE', 'Africa/Accra');
define('APP_NAME', 'Biometric Attendance System');
define('APP_VERSION', '2.0.0');

// ============================================================
// EMAIL SETTINGS
// ============================================================
// define('MAIL_FROM', 'attendance@yourcompany.com');
// define('MAIL_FROM_NAME', 'Biometric Attendance Report');

?>
