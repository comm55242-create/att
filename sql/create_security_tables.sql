-- ============================================================
-- Biometric Attendance System - Security Tables
-- ============================================================
-- 
-- This script creates the admin_users and login_logs tables
-- Run this on the Att2014 database
--
-- INSTRUCTIONS:
-- 1. Connect to your SQL Server (192.168.0.20)
-- 2. Select the Att2014 database
-- 3. Execute this script
--
-- ============================================================

USE Att2014;
GO

-- ============================================================
-- Admin Users Table
-- ============================================================
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'admin_users')
BEGIN
    CREATE TABLE admin_users (
        id INT IDENTITY(1,1) PRIMARY KEY,
        username NVARCHAR(50) NOT NULL UNIQUE,
        password_hash NVARCHAR(255) NOT NULL,
        full_name NVARCHAR(100) NOT NULL,
        email NVARCHAR(100) NULL,
        role NVARCHAR(20) NOT NULL DEFAULT 'user',
        status NVARCHAR(20) NOT NULL DEFAULT 'active',
        created_at DATETIME NOT NULL DEFAULT GETDATE(),
        updated_at DATETIME NULL,
        last_login DATETIME NULL
    );
    
    PRINT 'Created table: admin_users';
END
ELSE
BEGIN
    PRINT 'Table admin_users already exists';
END
GO

-- ============================================================
-- Login Logs Table
-- ============================================================
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'login_logs')
BEGIN
    CREATE TABLE login_logs (
        id INT IDENTITY(1,1) PRIMARY KEY,
        user_id INT NULL,
        username NVARCHAR(50) NOT NULL,
        ip_address NVARCHAR(45) NULL,
        user_agent NVARCHAR(500) NULL,
        status NVARCHAR(20) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT GETDATE(),
        
        FOREIGN KEY (user_id) REFERENCES admin_users(id)
    );
    
    CREATE INDEX IX_login_logs_user ON login_logs(user_id);
    CREATE INDEX IX_login_logs_created ON login_logs(created_at);
    
    PRINT 'Created table: login_logs';
END
ELSE
BEGIN
    PRINT 'Table login_logs already exists';
END
GO

-- ============================================================
-- Audit Logs Table (for tracking data changes)
-- ============================================================
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'audit_logs')
BEGIN
    CREATE TABLE audit_logs (
        id INT IDENTITY(1,1) PRIMARY KEY,
        user_id INT NULL,
        action NVARCHAR(50) NOT NULL,
        table_name NVARCHAR(100) NOT NULL,
        record_id NVARCHAR(100) NULL,
        old_values NVARCHAR(MAX) NULL,
        new_values NVARCHAR(MAX) NULL,
        ip_address NVARCHAR(45) NULL,
        created_at DATETIME NOT NULL DEFAULT GETDATE(),
        
        FOREIGN KEY (user_id) REFERENCES admin_users(id)
    );
    
    CREATE INDEX IX_audit_logs_user ON audit_logs(user_id);
    CREATE INDEX IX_audit_logs_action ON audit_logs(action);
    CREATE INDEX IX_audit_logs_created ON audit_logs(created_at);
    
    PRINT 'Created table: audit_logs';
END
ELSE
BEGIN
    PRINT 'Table audit_logs already exists';
END
GO

-- ============================================================
-- Insert Default Admin User
-- ============================================================
-- Password: Admin@123 (bcrypt hash)
-- IMPORTANT: Change this password immediately after first login!
-- ============================================================
IF NOT EXISTS (SELECT * FROM admin_users WHERE username = 'admin')
BEGIN
    INSERT INTO admin_users (username, password_hash, full_name, role, status)
    VALUES (
        'admin',
        '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X9g1h1Q1KQJZYCCOe',
        'System Administrator',
        'admin',
        'active'
    );
    
    PRINT 'Created default admin user (password: Admin@123)';
END
ELSE
BEGIN
    PRINT 'Admin user already exists';
END
GO

-- ============================================================
-- View: Show all admin users (without password hash)
-- ============================================================
IF EXISTS (SELECT * FROM sys.views WHERE name = 'v_admin_users')
    DROP VIEW v_admin_users;
GO

CREATE VIEW v_admin_users AS
SELECT 
    id,
    username,
    full_name,
    email,
    role,
    status,
    created_at,
    last_login
FROM admin_users;
GO

PRINT 'Created view: v_admin_users';
GO

-- ============================================================
-- Summary
-- ============================================================
PRINT '';
PRINT '============================================================';
PRINT 'Security tables created successfully!';
PRINT '';
PRINT 'Tables Created:';
PRINT '  - admin_users (stores user credentials)';
PRINT '  - login_logs (tracks login attempts)';
PRINT '  - audit_logs (tracks data changes)';
PRINT '';
PRINT 'Default Admin User:';
PRINT '  Username: admin';
PRINT '  Password: Admin@123';
PRINT '';
PRINT 'IMPORTANT: Change the admin password after first login!';
PRINT '============================================================';
GO
