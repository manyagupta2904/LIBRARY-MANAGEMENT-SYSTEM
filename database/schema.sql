-- ============================================================
-- Library Management System - Database Schema
-- BCS-651 | Dr. A.P.J. Abdul Kalam Technical University
-- Version: 1.0 | Date: May 2026
-- ============================================================

CREATE DATABASE IF NOT EXISTS library_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE library_db;

-- ============================================================
-- TABLE: users
-- Handles authentication for Admin, Librarian, Member roles
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL COMMENT 'bcrypt hashed',
    role        ENUM('admin', 'librarian', 'member') NOT NULL DEFAULT 'member',
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    failed_attempts TINYINT  NOT NULL DEFAULT 0,
    locked_until    DATETIME NULL,
    last_login  DATETIME     NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: members
-- Extended profile for library members (students/faculty)
-- ============================================================
CREATE TABLE IF NOT EXISTS members (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL UNIQUE,
    membership_id   VARCHAR(20)  NOT NULL UNIQUE COMMENT 'Auto-generated e.g. LIB-2026-0001',
    full_name       VARCHAR(100) NOT NULL,
    department      VARCHAR(100) NULL,
    phone           VARCHAR(15)  NULL,
    address         TEXT         NULL,
    membership_type ENUM('student', 'faculty', 'staff') NOT NULL DEFAULT 'student',
    membership_start DATE        NOT NULL,
    membership_end  DATE         NOT NULL,
    is_active       TINYINT(1)  NOT NULL DEFAULT 1,
    created_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_membership_id (membership_id),
    INDEX idx_full_name (full_name)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: books
-- Book catalog with inventory tracking
-- ============================================================
CREATE TABLE IF NOT EXISTS books (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    isbn            VARCHAR(20)  NOT NULL UNIQUE,
    title           VARCHAR(255) NOT NULL,
    author          VARCHAR(255) NOT NULL,
    publisher       VARCHAR(150) NULL,
    publication_year YEAR        NULL,
    category        VARCHAR(100) NULL,
    subject         VARCHAR(100) NULL,
    edition         VARCHAR(20)  NULL,
    total_copies    INT UNSIGNED NOT NULL DEFAULT 1,
    available_copies INT UNSIGNED NOT NULL DEFAULT 1,
    location        VARCHAR(50)  NULL COMMENT 'Shelf/rack reference',
    cover_image     VARCHAR(255) NULL,
    description     TEXT         NULL,
    is_active       TINYINT(1)  NOT NULL DEFAULT 1,
    added_by        INT UNSIGNED NULL,
    created_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL,
    FULLTEXT INDEX ft_search (title, author, isbn),
    INDEX idx_category (category),
    INDEX idx_author (author),
    INDEX idx_isbn (isbn)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: transactions
-- Book issue and return records
-- ============================================================
CREATE TABLE IF NOT EXISTS transactions (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    member_id       INT UNSIGNED NOT NULL,
    book_id         INT UNSIGNED NOT NULL,
    issued_by       INT UNSIGNED NOT NULL COMMENT 'Librarian user_id',
    issue_date      DATE         NOT NULL,
    due_date        DATE         NOT NULL,
    return_date     DATE         NULL,
    returned_to     INT UNSIGNED NULL COMMENT 'Librarian who processed return',
    status          ENUM('issued', 'returned', 'overdue', 'renewed') NOT NULL DEFAULT 'issued',
    renewal_count   TINYINT UNSIGNED NOT NULL DEFAULT 0,
    notes           TEXT         NULL,
    created_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE RESTRICT,
    FOREIGN KEY (book_id)   REFERENCES books(id)   ON DELETE RESTRICT,
    FOREIGN KEY (issued_by) REFERENCES users(id)   ON DELETE RESTRICT,
    FOREIGN KEY (returned_to) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_member (member_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: fines
-- Fine calculation and payment tracking
-- ============================================================
CREATE TABLE IF NOT EXISTS fines (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_id  INT UNSIGNED NOT NULL,
    member_id       INT UNSIGNED NOT NULL,
    overdue_days    INT UNSIGNED NOT NULL DEFAULT 0,
    fine_per_day    DECIMAL(8,2) NOT NULL DEFAULT 1.00 COMMENT 'In INR',
    total_fine      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    amount_paid     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_status  ENUM('pending', 'partial', 'paid', 'waived') NOT NULL DEFAULT 'pending',
    payment_date    DATETIME     NULL,
    collected_by    INT UNSIGNED NULL,
    waived_by       INT UNSIGNED NULL,
    waive_reason    TEXT         NULL,
    created_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id)     REFERENCES members(id)      ON DELETE RESTRICT,
    FOREIGN KEY (collected_by)  REFERENCES users(id)        ON DELETE SET NULL,
    FOREIGN KEY (waived_by)     REFERENCES users(id)        ON DELETE SET NULL,
    INDEX idx_payment_status (payment_status),
    INDEX idx_member_fines (member_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: audit_logs
-- System activity audit trail (FR-06)
-- ============================================================
CREATE TABLE IF NOT EXISTS audit_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NULL,
    action      VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50)  NULL COMMENT 'e.g. book, member, transaction',
    entity_id   INT UNSIGNED NULL,
    description TEXT         NULL,
    ip_address  VARCHAR(45)  NULL,
    user_agent  VARCHAR(255) NULL,
    created_at  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: system_settings
-- Configurable parameters (fine rate, loan period, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS system_settings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_val VARCHAR(500) NOT NULL,
    description VARCHAR(255) NULL,
    updated_by  INT UNSIGNED NULL,
    updated_at  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Default system settings
INSERT INTO system_settings (setting_key, setting_val, description) VALUES
('loan_period_days',  '14',    'Default book loan period in days'),
('fine_per_day',      '1.00',  'Fine amount per overdue day (INR)'),
('max_books_per_member', '3',  'Maximum books a member can borrow simultaneously'),
('session_timeout',   '1800',  'Session timeout in seconds (30 minutes)'),
('reminder_days',     '2',     'Days before due date to send email reminder'),
('app_name',          'Library Management System', 'Application name'),
('institution_name',  'Dr. A.P.J. Abdul Kalam Technical University', 'Institution name');
