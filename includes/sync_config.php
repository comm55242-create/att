<?php
/**
 * Sync Configuration File
 * 
 * This file contains configuration settings for the CrossChex auto-sync process.
 * Modify these settings to customize sync behavior.
 */

return [
    // ========================================
    // Database Connections
    // ========================================
    'database' => [
        // Main CrossChex database (source)
        'crosschex' => [
            'driver' => 'odbc',
            'dsn' => "Driver={SQL Server};Server=192.168.0.23\\SQLEXPRESS;Database=att2000SQL1;",
            'username' => 'sa',
            'password' => 'sa',
        ],
    ],

    // ========================================
    // Sync Settings
    // ========================================
    'sync' => [
        // Enable/disable sync
        'enabled' => true,
        
        // Number of days to look back for attendance records
        'days_back' => 7,
        
        // Sync interval in minutes (for reference - actual scheduling done by Task Scheduler)
        'interval_minutes' => 5,
        
        // Use stored procedure for sync (faster) or PHP-based sync
        'use_stored_procedure' => true,
    ],

    // ========================================
    // Logging Settings
    // ========================================
    'logging' => [
        // Enable file logging
        'enabled' => true,
        
        // Log file path
        'file_path' => __DIR__ . '/../logs/sync.log',
        
        // Log level: 'debug', 'info', 'warning', 'error'
        'level' => 'info',
        
        // Maximum log file size in bytes (5MB)
        'max_size' => 5 * 1024 * 1024,
        
        // Number of backup log files to keep
        'backup_count' => 5,
    ],

    // ========================================
    // Machine Filters
    // ========================================
    'machines' => [
        // Sync all machines if empty, or specify machine aliases to include
        'include' => [],  // e.g., ['CWH', 'CENTURY', 'CP']
        
        // Machine aliases to exclude from sync
        'exclude' => ['EXTRAMAILS'],
    ],

    // ========================================
    // Notification Settings (Future Enhancement)
    // ========================================
    'notifications' => [
        // Email notifications on sync failure
        'email_on_failure' => false,
        'email_recipients' => [],
    ],
];
