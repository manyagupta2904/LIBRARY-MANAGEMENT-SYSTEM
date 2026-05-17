-- ============================================================
-- Library Management System - Seed Data
-- Run AFTER schema.sql
-- ============================================================

USE library_db;

-- ============================================================
-- USERS (passwords are bcrypt of: Admin@123 / Lib@123 / Member@123)
-- ============================================================
INSERT INTO users (username, email, password, role) VALUES
('admin',      'admin@library.ac.in',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('librarian1', 'lib1@library.ac.in',       '$2y$10$TKh8H1.PfuPhX8Hg1MK/5.VXfY6nPSv0bYJomHGdZZ6zLM9.qZX6', 'librarian'),
('librarian2', 'lib2@library.ac.in',       '$2y$10$TKh8H1.PfuPhX8Hg1MK/5.VXfY6nPSv0bYJomHGdZZ6zLM9.qZX6', 'librarian'),
('member001',  'rajesh.kumar@aktu.ac.in',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('member002',  'priya.sharma@aktu.ac.in',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('member003',  'ankit.verma@aktu.ac.in',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member');

-- ============================================================
-- MEMBERS
-- ============================================================
INSERT INTO members (user_id, membership_id, full_name, department, phone, membership_type, membership_start, membership_end) VALUES
(4, 'LIB-2026-0001', 'Rajesh Kumar',  'Computer Science',    '9876543210', 'student', '2026-01-01', '2027-01-01'),
(5, 'LIB-2026-0002', 'Priya Sharma',  'Information Technology', '9876543211', 'student', '2026-01-01', '2027-01-01'),
(6, 'LIB-2026-0003', 'Ankit Verma',   'Electronics',         '9876543212', 'student', '2026-01-01', '2027-01-01');

-- ============================================================
-- BOOKS
-- ============================================================
INSERT INTO books (isbn, title, author, publisher, publication_year, category, subject, edition, total_copies, available_copies) VALUES
('978-0132350884', 'Clean Code',                        'Robert C. Martin',    'Prentice Hall',     2008, 'Computer Science', 'Software Engineering', '1st', 3, 3),
('978-0201633610', 'Design Patterns',                   'Gang of Four',        'Addison-Wesley',    1994, 'Computer Science', 'Software Design',      '1st', 2, 2),
('978-0137081073', 'The Pragmatic Programmer',          'David Thomas',        'Addison-Wesley',    2019, 'Computer Science', 'Software Engineering', '2nd', 2, 2),
('978-0131103627', 'The C Programming Language',        'Kernighan & Ritchie', 'Prentice Hall',     1988, 'Computer Science', 'Programming',          '2nd', 4, 4),
('978-0596007126', 'Head First Design Patterns',        'Eric Freeman',        'O\'Reilly Media',   2004, 'Computer Science', 'Object Oriented',      '1st', 2, 2),
('978-0470484746', 'Software Engineering',              'Ian Sommerville',     'Pearson Education', 2010, 'Computer Science', 'Software Engineering', '9th', 5, 5),
('978-0073523408', 'Introduction to Algorithms',        'Cormen et al.',       'MIT Press',         2009, 'Computer Science', 'Algorithms',           '3rd', 3, 3),
('978-8120336922', 'Database System Concepts',          'Silberschatz et al.', 'McGraw Hill',       2010, 'Computer Science', 'Databases',            '6th', 4, 4),
('978-9354731419', 'Operating System Concepts',         'Silberschatz et al.', 'Wiley',             2018, 'Computer Science', 'Operating Systems',    '10th', 3, 3),
('978-8131726235', 'Computer Networks',                 'Andrew Tanenbaum',    'Pearson Education', 2010, 'Computer Science', 'Networking',           '5th', 3, 3);
