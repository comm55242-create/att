-- ============================================
-- CrossChex Auto-Sync Database Schema
-- Run this script on: 192.168.0.23\SQLEXPRESS
-- Database: att2000SQL1
-- ============================================

USE att2000SQL1;
GO

-- ============================================
-- Table: synced_attendance
-- Stores processed daily attendance records
-- ============================================
IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='synced_attendance' AND xtype='U')
BEGIN
    CREATE TABLE synced_attendance (
        id INT IDENTITY(1,1) PRIMARY KEY,
        user_id VARCHAR(50) NOT NULL,
        name VARCHAR(100),
        department VARCHAR(100),
        check_date DATE NOT NULL,
        in_time DATETIME,
        out_time DATETIME,
        total_minutes INT,
        machine_alias VARCHAR(50),
        punch_count INT DEFAULT 0,
        created_at DATETIME DEFAULT GETDATE(),
        updated_at DATETIME DEFAULT GETDATE(),
        CONSTRAINT unique_daily_attendance UNIQUE (user_id, check_date, machine_alias)
    );
    
    -- Indexes for faster queries
    CREATE INDEX idx_synced_date ON synced_attendance(check_date);
    CREATE INDEX idx_synced_user ON synced_attendance(user_id);
    CREATE INDEX idx_synced_machine ON synced_attendance(machine_alias);
    
    PRINT 'Table synced_attendance created successfully.';
END
ELSE
BEGIN
    PRINT 'Table synced_attendance already exists.';
END
GO

-- ============================================
-- Table: sync_log
-- Logs each sync operation for monitoring
-- ============================================
IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='sync_log' AND xtype='U')
BEGIN
    CREATE TABLE sync_log (
        id INT IDENTITY(1,1) PRIMARY KEY,
        sync_time DATETIME DEFAULT GETDATE(),
        records_processed INT DEFAULT 0,
        records_inserted INT DEFAULT 0,
        records_updated INT DEFAULT 0,
        last_checktime DATETIME,
        duration_seconds INT,
        status VARCHAR(20) DEFAULT 'success',
        message VARCHAR(500)
    );
    
    CREATE INDEX idx_sync_time ON sync_log(sync_time);
    
    PRINT 'Table sync_log created successfully.';
END
ELSE
BEGIN
    PRINT 'Table sync_log already exists.';
END
GO

-- ============================================
-- Table: sync_config
-- Stores sync configuration
-- ============================================
IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='sync_config' AND xtype='U')
BEGIN
    CREATE TABLE sync_config (
        id INT IDENTITY(1,1) PRIMARY KEY,
        config_key VARCHAR(50) UNIQUE NOT NULL,
        config_value VARCHAR(255),
        description VARCHAR(255),
        updated_at DATETIME DEFAULT GETDATE()
    );
    
    -- Insert default config values
    INSERT INTO sync_config (config_key, config_value, description) VALUES
    ('sync_enabled', '1', 'Enable/disable sync (1=enabled, 0=disabled)'),
    ('sync_days_back', '7', 'Number of days to look back for records'),
    ('last_full_sync', NULL, 'Timestamp of last full sync');
    
    PRINT 'Table sync_config created successfully with default values.';
END
ELSE
BEGIN
    PRINT 'Table sync_config already exists.';
END
GO

-- ============================================
-- Stored Procedure: sp_sync_attendance
-- Syncs attendance data from checkinout to synced_attendance
-- ============================================
IF EXISTS (SELECT * FROM sys.objects WHERE type = 'P' AND name = 'sp_sync_attendance')
    DROP PROCEDURE sp_sync_attendance;
GO

CREATE PROCEDURE sp_sync_attendance
    @days_back INT = 7
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @start_date DATE = DATEADD(DAY, -@days_back, GETDATE());
    DECLARE @records_processed INT = 0;
    DECLARE @start_time DATETIME = GETDATE();
    
    -- Merge attendance data (Insert new, Update existing)
    MERGE synced_attendance AS target
    USING (
        SELECT 
            u.Name AS user_id,
            u.street AS name,
            u.Title AS department,
            CAST(c.CheckTime AS DATE) AS check_date,
            MIN(c.CheckTime) AS in_time,
            MAX(c.CheckTime) AS out_time,
            DATEDIFF(MINUTE, MIN(c.CheckTime), MAX(c.CheckTime)) AS total_minutes,
            m.MachineAlias AS machine_alias,
            COUNT(*) AS punch_count
        FROM userinfo u
        INNER JOIN checkinout c ON u.USERID = c.USERID
        LEFT JOIN Machines m ON c.SENSORID = m.MachineNumber
        WHERE CAST(c.CheckTime AS DATE) >= @start_date
        GROUP BY u.Name, u.street, u.Title, CAST(c.CheckTime AS DATE), m.MachineAlias
    ) AS source
    ON target.user_id = source.user_id 
       AND target.check_date = source.check_date 
       AND ISNULL(target.machine_alias, '') = ISNULL(source.machine_alias, '')
    
    WHEN MATCHED AND (
        target.in_time != source.in_time 
        OR target.out_time != source.out_time 
        OR target.punch_count != source.punch_count
    ) THEN
        UPDATE SET 
            target.in_time = source.in_time,
            target.out_time = source.out_time,
            target.total_minutes = source.total_minutes,
            target.punch_count = source.punch_count,
            target.updated_at = GETDATE()
    
    WHEN NOT MATCHED THEN
        INSERT (user_id, name, department, check_date, in_time, out_time, total_minutes, machine_alias, punch_count)
        VALUES (source.user_id, source.name, source.department, source.check_date, source.in_time, source.out_time, source.total_minutes, source.machine_alias, source.punch_count);
    
    SET @records_processed = @@ROWCOUNT;
    
    -- Log the sync operation
    INSERT INTO sync_log (records_processed, last_checktime, duration_seconds, status, message)
    VALUES (
        @records_processed,
        (SELECT MAX(CheckTime) FROM checkinout),
        DATEDIFF(SECOND, @start_time, GETDATE()),
        'success',
        'Sync completed successfully'
    );
    
    SELECT @records_processed AS records_processed;
END
GO

PRINT 'Stored procedure sp_sync_attendance created successfully.';
GO
