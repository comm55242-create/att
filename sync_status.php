<?php
/**
 * Sync Status Dashboard
 * 
 * This page displays the status of the CrossChex auto-sync system.
 * Access via browser: http://localhost/bio/sync_status.php
 */

include('includes/connexion.php');

date_default_timezone_set("Africa/Accra");

// Get sync statistics
$stats = [
    'last_sync' => null,
    'total_syncs_today' => 0,
    'total_records_synced' => 0,
    'last_error' => null,
    'sync_history' => [],
    'tables_exist' => false
];

// Check if sync tables exist
try {
    $checkTable = $conn->query("SELECT TOP 1 1 FROM sync_log");
    $stats['tables_exist'] = true;
    
    // Get last sync
    $lastSync = $conn->query("SELECT TOP 1 * FROM sync_log ORDER BY sync_time DESC")->fetch(PDO::FETCH_ASSOC);
    if ($lastSync) {
        $stats['last_sync'] = $lastSync;
    }
    
    // Get today's sync count
    $todayCount = $conn->query("SELECT COUNT(*) as cnt FROM sync_log WHERE CAST(sync_time AS DATE) = CAST(GETDATE() AS DATE)")->fetch(PDO::FETCH_ASSOC);
    $stats['total_syncs_today'] = $todayCount['cnt'];
    
    // Get total records in synced_attendance
    $totalRecords = $conn->query("SELECT COUNT(*) as cnt FROM synced_attendance")->fetch(PDO::FETCH_ASSOC);
    $stats['total_records_synced'] = $totalRecords['cnt'];
    
    // Get last error
    $lastError = $conn->query("SELECT TOP 1 * FROM sync_log WHERE status = 'error' ORDER BY sync_time DESC")->fetch(PDO::FETCH_ASSOC);
    if ($lastError) {
        $stats['last_error'] = $lastError;
    }
    
    // Get sync history (last 20)
    $history = $conn->query("SELECT TOP 20 * FROM sync_log ORDER BY sync_time DESC")->fetchAll(PDO::FETCH_ASSOC);
    $stats['sync_history'] = $history;
    
} catch (PDOException $e) {
    $stats['tables_exist'] = false;
}

// Get latest attendance records
$latestAttendance = [];
try {
    $stmt = $conn->query("
        SELECT TOP 10 
            user_id, name, check_date, 
            CONVERT(VARCHAR(8), in_time, 108) as in_time,
            CONVERT(VARCHAR(8), out_time, 108) as out_time,
            total_minutes, machine_alias, punch_count
        FROM synced_attendance 
        ORDER BY updated_at DESC
    ");
    $latestAttendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Table doesn't exist
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrossChex Sync Status</title>
    <meta http-equiv="refresh" content="60">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: #fff;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            background: linear-gradient(90deg, #00d4ff, #7b2ff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .status-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .status-card h3 {
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 10px;
        }
        .status-card .value {
            font-size: 1.8rem;
            font-weight: bold;
        }
        .status-card .subtitle {
            font-size: 0.85rem;
            color: #888;
            margin-top: 5px;
        }
        .status-success { color: #00ff88; }
        .status-error { color: #ff4757; }
        .status-warning { color: #ffa502; }
        
        .section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .section h2 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        th {
            background: rgba(255, 255, 255, 0.05);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #888;
        }
        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-success {
            background: rgba(0, 255, 136, 0.2);
            color: #00ff88;
        }
        .badge-error {
            background: rgba(255, 71, 87, 0.2);
            color: #ff4757;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-warning {
            background: rgba(255, 165, 2, 0.2);
            border: 1px solid rgba(255, 165, 2, 0.3);
            color: #ffa502;
        }
        .alert-error {
            background: rgba(255, 71, 87, 0.2);
            border: 1px solid rgba(255, 71, 87, 0.3);
            color: #ff4757;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(90deg, #00d4ff, #7b2ff7);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .time-ago {
            color: #888;
            font-size: 0.85rem;
        }
        .refresh-note {
            text-align: center;
            color: #666;
            font-size: 0.85rem;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 CrossChex Sync Status</h1>
        
        <?php if (!$stats['tables_exist']): ?>
        <div class="alert alert-warning">
            <strong>⚠️ Sync tables not found!</strong><br>
            Please run the SQL script to create the sync tables:<br>
            <code>sql/create_sync_tables.sql</code>
        </div>
        <?php endif; ?>
        
        <?php if ($stats['last_error'] && strtotime($stats['last_error']['sync_time']) > strtotime('-1 hour')): ?>
        <div class="alert alert-error">
            <strong>❌ Recent Sync Error</strong><br>
            <?= htmlspecialchars($stats['last_error']['message']) ?><br>
            <span class="time-ago">at <?= $stats['last_error']['sync_time'] ?></span>
        </div>
        <?php endif; ?>
        
        <!-- Status Cards -->
        <div class="status-grid">
            <div class="status-card">
                <h3>Last Sync</h3>
                <div class="value <?= $stats['last_sync'] ? 'status-success' : 'status-warning' ?>">
                    <?php if ($stats['last_sync']): ?>
                        <?= date('H:i:s', strtotime($stats['last_sync']['sync_time'])) ?>
                    <?php else: ?>
                        Never
                    <?php endif; ?>
                </div>
                <div class="subtitle">
                    <?php if ($stats['last_sync']): ?>
                        <?= date('M j, Y', strtotime($stats['last_sync']['sync_time'])) ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="status-card">
                <h3>Syncs Today</h3>
                <div class="value"><?= number_format($stats['total_syncs_today']) ?></div>
                <div class="subtitle">sync operations</div>
            </div>
            
            <div class="status-card">
                <h3>Total Records</h3>
                <div class="value"><?= number_format($stats['total_records_synced']) ?></div>
                <div class="subtitle">in synced_attendance</div>
            </div>
            
            <div class="status-card">
                <h3>Last Processed</h3>
                <div class="value">
                    <?= $stats['last_sync'] ? number_format($stats['last_sync']['records_processed']) : '0' ?>
                </div>
                <div class="subtitle">records last sync</div>
            </div>
        </div>
        
        <!-- Latest Synced Attendance -->
        <?php if (!empty($latestAttendance)): ?>
        <div class="section">
            <h2>📋 Latest Synced Attendance</h2>
            <table>
                <thead>
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>In Time</th>
                        <th>Out Time</th>
                        <th>Hours</th>
                        <th>Machine</th>
                        <th>Punches</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latestAttendance as $record): ?>
                    <tr>
                        <td><?= htmlspecialchars($record['user_id']) ?></td>
                        <td><?= htmlspecialchars($record['name']) ?></td>
                        <td><?= date('M j', strtotime($record['check_date'])) ?></td>
                        <td><?= $record['in_time'] ?></td>
                        <td><?= $record['out_time'] ?></td>
                        <td><?= floor($record['total_minutes'] / 60) ?>h <?= $record['total_minutes'] % 60 ?>m</td>
                        <td><?= htmlspecialchars($record['machine_alias']) ?></td>
                        <td><?= $record['punch_count'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <!-- Sync History -->
        <?php if (!empty($stats['sync_history'])): ?>
        <div class="section">
            <h2>📊 Sync History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Records</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats['sync_history'] as $log): ?>
                    <tr>
                        <td><?= date('M j, H:i:s', strtotime($log['sync_time'])) ?></td>
                        <td><?= number_format($log['records_processed']) ?></td>
                        <td><?= $log['duration_seconds'] ?>s</td>
                        <td>
                            <span class="badge <?= $log['status'] === 'success' ? 'badge-success' : 'badge-error' ?>">
                                <?= strtoupper($log['status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($log['message']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <!-- Manual Sync Button -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="sync_attendance.php" class="btn" onclick="return confirm('Run sync now?')">
                🔄 Run Sync Now
            </a>
        </div>
        
        <p class="refresh-note">
            This page auto-refreshes every 60 seconds.<br>
            Last refreshed: <?= date('Y-m-d H:i:s') ?>
        </p>
    </div>
</body>
</html>
