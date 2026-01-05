<?php
/**
 * CrossChex Attendance Auto-Sync Script
 * 
 * This script synchronizes attendance data from the CrossChex checkinout table
 * to a processed synced_attendance table every 5 minutes.
 * 
 * Run via Windows Task Scheduler or directly via CLI:
 * php sync_attendance.php
 * 
 * @author Automated Sync System
 * @version 1.0
 */

// Set timezone
date_default_timezone_set("Africa/Accra");

// Error reporting for CLI
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
$config = require __DIR__ . '/includes/sync_config.php';

// Create logs directory if it doesn't exist
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

/**
 * Write to log file
 */
function writeLog($message, $level = 'INFO') {
    global $config;
    
    if (!$config['logging']['enabled']) {
        return;
    }
    
    $logFile = $config['logging']['file_path'];
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    // Rotate log if too large
    if (file_exists($logFile) && filesize($logFile) > $config['logging']['max_size']) {
        $backupFile = $logFile . '.' . date('Y-m-d-His') . '.bak';
        rename($logFile, $backupFile);
        
        // Clean up old backups
        $backups = glob($logFile . '.*.bak');
        if (count($backups) > $config['logging']['backup_count']) {
            usort($backups, function($a, $b) { return filemtime($a) - filemtime($b); });
            while (count($backups) > $config['logging']['backup_count']) {
                unlink(array_shift($backups));
            }
        }
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
    
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    // Also output to console when running from CLI
    if (php_sapi_name() === 'cli') {
        echo $logMessage;
    }
}

/**
 * Connect to the database
 */
function connectDatabase($config) {
    try {
        $dbConfig = $config['database']['crosschex'];
        $conn = new PDO(
            "odbc:" . $dbConfig['dsn'],
            $dbConfig['username'],
            $dbConfig['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        return $conn;
    } catch (PDOException $e) {
        writeLog("Database connection failed: " . $e->getMessage(), 'ERROR');
        return null;
    }
}

/**
 * Check if sync tables exist
 */
function checkSyncTablesExist($conn) {
    try {
        $result = $conn->query("SELECT TOP 1 1 FROM synced_attendance");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Sync using stored procedure (faster)
 */
function syncUsingStoredProcedure($conn, $daysBack) {
    try {
        $stmt = $conn->prepare("EXEC sp_sync_attendance @days_back = ?");
        $stmt->execute([$daysBack]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int)$result['records_processed'] : 0;
    } catch (PDOException $e) {
        writeLog("Stored procedure sync failed: " . $e->getMessage(), 'ERROR');
        return -1;
    }
}

/**
 * Sync using PHP (fallback method)
 */
function syncUsingPHP($conn, $daysBack) {
    $startDate = date('Y-m-d', strtotime("-$daysBack days"));
    $recordsProcessed = 0;
    
    try {
        // Fetch aggregated attendance data
        $sql = "
            SELECT 
                u.Name AS user_id,
                u.street AS name,
                u.Title AS department,
                CONVERT(DATE, c.CheckTime) AS check_date,
                MIN(c.CheckTime) AS in_time,
                MAX(c.CheckTime) AS out_time,
                DATEDIFF(MINUTE, MIN(c.CheckTime), MAX(c.CheckTime)) AS total_minutes,
                m.MachineAlias AS machine_alias,
                COUNT(*) AS punch_count
            FROM userinfo u
            INNER JOIN checkinout c ON u.USERID = c.USERID
            LEFT JOIN Machines m ON c.SENSORID = m.MachineNumber
            WHERE CONVERT(DATE, c.CheckTime) >= ?
            GROUP BY u.Name, u.street, u.Title, CONVERT(DATE, c.CheckTime), m.MachineAlias
        ";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([$startDate]);
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Prepare merge statement
        $mergeSql = "
            MERGE synced_attendance AS target
            USING (SELECT ? AS user_id, ? AS name, ? AS department, ? AS check_date, 
                          ? AS in_time, ? AS out_time, ? AS total_minutes, 
                          ? AS machine_alias, ? AS punch_count) AS source
            ON target.user_id = source.user_id 
               AND target.check_date = source.check_date 
               AND ISNULL(target.machine_alias, '') = ISNULL(source.machine_alias, '')
            WHEN MATCHED THEN
                UPDATE SET 
                    in_time = source.in_time,
                    out_time = source.out_time,
                    total_minutes = source.total_minutes,
                    punch_count = source.punch_count,
                    updated_at = GETDATE()
            WHEN NOT MATCHED THEN
                INSERT (user_id, name, department, check_date, in_time, out_time, total_minutes, machine_alias, punch_count)
                VALUES (source.user_id, source.name, source.department, source.check_date, 
                        source.in_time, source.out_time, source.total_minutes, source.machine_alias, source.punch_count);
        ";
        
        $mergeStmt = $conn->prepare($mergeSql);
        
        foreach ($records as $record) {
            $mergeStmt->execute([
                $record['user_id'],
                $record['name'],
                $record['department'],
                $record['check_date'],
                $record['in_time'],
                $record['out_time'],
                $record['total_minutes'],
                $record['machine_alias'],
                $record['punch_count']
            ]);
            $recordsProcessed++;
        }
        
        return $recordsProcessed;
        
    } catch (PDOException $e) {
        writeLog("PHP sync failed: " . $e->getMessage(), 'ERROR');
        return -1;
    }
}

/**
 * Log sync operation to database
 */
function logSyncToDatabase($conn, $recordsProcessed, $status, $message, $durationSeconds) {
    try {
        $sql = "INSERT INTO sync_log (records_processed, last_checktime, duration_seconds, status, message) 
                VALUES (?, (SELECT MAX(CheckTime) FROM checkinout), ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$recordsProcessed, $durationSeconds, $status, $message]);
    } catch (PDOException $e) {
        writeLog("Failed to log sync to database: " . $e->getMessage(), 'WARNING');
    }
}

/**
 * Main sync function
 */
function runSync() {
    global $config;
    
    $startTime = microtime(true);
    
    writeLog("=== Starting CrossChex Sync ===");
    
    // Check if sync is enabled
    if (!$config['sync']['enabled']) {
        writeLog("Sync is disabled in configuration. Exiting.", 'WARNING');
        return;
    }
    
    // Connect to database
    $conn = connectDatabase($config);
    if (!$conn) {
        writeLog("Failed to connect to database. Exiting.", 'ERROR');
        return;
    }
    
    // Check if sync tables exist
    if (!checkSyncTablesExist($conn)) {
        writeLog("Sync tables do not exist. Please run sql/create_sync_tables.sql first.", 'ERROR');
        writeLog("Falling back to direct checkinout query mode...", 'WARNING');
        
        // Even without sync tables, we can still log that sync was attempted
        return;
    }
    
    // Perform sync
    $daysBack = $config['sync']['days_back'];
    $recordsProcessed = 0;
    $status = 'success';
    $message = '';
    
    if ($config['sync']['use_stored_procedure']) {
        writeLog("Using stored procedure for sync...");
        $recordsProcessed = syncUsingStoredProcedure($conn, $daysBack);
        
        if ($recordsProcessed < 0) {
            writeLog("Stored procedure failed, falling back to PHP sync...", 'WARNING');
            $recordsProcessed = syncUsingPHP($conn, $daysBack);
        }
    } else {
        writeLog("Using PHP-based sync...");
        $recordsProcessed = syncUsingPHP($conn, $daysBack);
    }
    
    $endTime = microtime(true);
    $durationSeconds = round($endTime - $startTime);
    
    if ($recordsProcessed >= 0) {
        $message = "Synced $recordsProcessed records in {$durationSeconds}s";
        writeLog($message);
    } else {
        $status = 'error';
        $message = "Sync failed with errors";
        writeLog($message, 'ERROR');
    }
    
    // Log to database
    logSyncToDatabase($conn, $recordsProcessed, $status, $message, $durationSeconds);
    
    writeLog("=== Sync Complete ===");
}

// Run the sync
runSync();
