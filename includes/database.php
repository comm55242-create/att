<?php
/**
 * ============================================================
 * Database Connection Manager
 * ============================================================
 * 
 * INSTRUCTIONS:
 * 1. First update config.php with your database credentials
 * 2. Uncomment the require_once and the connection sections below
 * 3. Replace the existing connexion.php includes with this file
 * 
 * ============================================================
 */

// Uncomment when config.php is ready:
// require_once __DIR__ . '/config.php';

/**
 * Database Connection Class
 */
class Database {
    private static $connections = [];
    
    /**
     * Get a database connection
     * @param string $type Connection type: 'primary', 'backup', 'crosschex', 'att2014'
     * @return PDO
     */
    public static function getConnection($type = 'primary') {
        if (!isset(self::$connections[$type])) {
            self::$connections[$type] = self::createConnection($type);
        }
        return self::$connections[$type];
    }
    
    /**
     * Create a new database connection
     */
    private static function createConnection($type) {
        $config = self::getConfig($type);
        
        try {
            $dsn = "odbc:Driver={SQL Server};Server={$config['host']};Database={$config['name']};";
            $pdo = new PDO(
                $dsn, 
                $config['user'], 
                $config['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
            return $pdo;
        } catch (PDOException $e) {
            error_log("Database connection failed ({$type}): " . $e->getMessage());
            throw new Exception("Database connection failed. Please contact administrator.");
        }
    }
    
    /**
     * Get configuration for connection type
     */
    private static function getConfig($type) {
        // ============================================================
        // UNCOMMENT THIS SECTION WHEN CONFIG.PHP IS READY
        // ============================================================
        /*
        $configs = [
            'primary' => [
                'host' => DB_PRIMARY_HOST,
                'name' => DB_PRIMARY_NAME,
                'user' => DB_PRIMARY_USER,
                'pass' => DB_PRIMARY_PASS
            ],
            'backup' => [
                'host' => DB_BACKUP_HOST,
                'name' => DB_BACKUP_NAME,
                'user' => DB_BACKUP_USER,
                'pass' => DB_BACKUP_PASS
            ],
            'crosschex' => [
                'host' => DB_CROSSCHEX_HOST,
                'name' => DB_CROSSCHEX_NAME,
                'user' => DB_CROSSCHEX_USER,
                'pass' => DB_CROSSCHEX_PASS
            ],
            'att2014' => [
                'host' => DB_ATT2014_HOST,
                'name' => DB_ATT2014_NAME,
                'user' => DB_ATT2014_USER,
                'pass' => DB_ATT2014_PASS
            ]
        ];
        
        if (!isset($configs[$type])) {
            throw new Exception("Unknown database type: {$type}");
        }
        
        return $configs[$type];
        */
        
        // TEMPORARY: Return empty config (will error if used)
        throw new Exception("Database not configured. Please update config.php first.");
    }
}

// ============================================================
// LEGACY COMPATIBILITY
// Uncomment below to create global connection variables
// that work with existing code
// ============================================================
/*
try {
    $conn = Database::getConnection('primary');
    $conn2 = Database::getConnection('primary');
    $connbck = Database::getConnection('backup');
    $connbck2 = Database::getConnection('backup');
    $con = Database::getConnection('crosschex');
    $connn = Database::getConnection('att2014');
} catch (Exception $e) {
    die("Database Error: " . $e->getMessage());
}
*/

?>
