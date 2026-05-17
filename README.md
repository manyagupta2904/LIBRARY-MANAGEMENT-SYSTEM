# 📚 Library Management System (LMS)

> **BCS-651 Software Engineering Lab | Dr. A.P.J. Abdul Kalam Technical University, Lucknow**

A fully functional, web-based Library Management System built with PHP 8.0, MySQL 8.0, and Bootstrap 5. Designed to automate and digitize all library operations — replacing manual, paper-based processes with a centralized digital platform.

---

## 🚀 Features

### 👤 Role-Based Access Control
| Role | Capabilities |
|------|-------------|
| **Administrator** | Full system access, user management, reports, system config |
| **Librarian** | Book catalog, issue/return books, member management, daily reports |
| **Member** | Search catalog, view borrowing history, check fines, view due dates |

### 📖 Core Modules
- **Book Management** — Add, edit, delete, search books by title/author/ISBN/category
- **Member Management** — Registration, profile updates, membership ID generation
- **Issue & Return** — Book issuance with auto due-date, return processing
- **Fine Management** — Automatic fine calculation (₹1/day default), payment tracking
- **Search & Catalog** — Full-text search with filters (year, subject, availability)
- **Reports & Notifications** — Daily/weekly/monthly reports, email due-date reminders
- **Audit Logging** — Complete login/logout and transaction audit trail

---

## 🛠️ Technology Stack

| Layer | Technology |
|-------|-----------|
| **Frontend** | HTML5, CSS3, Bootstrap 5, JavaScript, jQuery |
| **Backend** | PHP 8.0 (MVC architecture) |
| **Database** | MySQL 8.0 with PDO |
| **Server** | Apache (XAMPP / LAMP) |
| **Version Control** | Git / GitHub |
| **Dev Tools** | VS Code / NetBeans, XAMPP |

---

## 📁 Project Structure

```
library-management-system/
├── public/                  # Web root (point Apache here)
│   ├── index.php            # Application entry point
│   ├── css/
│   │   └── style.css        # Custom styles
│   ├── js/
│   │   └── app.js           # Frontend logic
│   └── uploads/
│       └── covers/          # Book cover images
├── src/
│   ├── controllers/         # Request handlers
│   │   ├── AuthController.php
│   │   ├── BookController.php
│   │   ├── MemberController.php
│   │   ├── TransactionController.php
│   │   ├── FineController.php
│   │   └── ReportController.php
│   ├── models/              # Database models
│   │   ├── User.php
│   │   ├── Book.php
│   │   ├── Member.php
│   │   ├── Transaction.php
│   │   └── Fine.php
│   ├── views/               # HTML templates
│   │   ├── admin/
│   │   ├── librarian/
│   │   ├── member/
│   │   └── shared/
│   └── middleware/
│       └── Auth.php         # Session/auth guard
├── config/
│   ├── database.php         # DB connection (PDO)
│   └── config.php           # App constants
├── database/
│   ├── schema.sql           # Full DB schema
│   └── seed.sql             # Sample data
├── tests/
│   └── test_cases.md        # Manual test cases (BCS-651)
├── docs/
│   ├── SRS.pdf
│   ├── Synopsis.pdf
│   └── ProjectReport.pdf
├── .htaccess                # URL rewriting
├── .env.example             # Environment template
├── .gitignore
└── README.md
```

---

## ⚙️ Installation & Setup

### Prerequisites
- PHP 8.0+
- MySQL 8.0+
- Apache with `mod_rewrite` enabled
- XAMPP (recommended for Windows) or LAMP stack

### 1. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/library-management-system.git
cd library-management-system
```

### 2. Configure the Database
```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import schema and seed data
mysql -u root -p library_db < database/schema.sql
mysql -u root -p library_db < database/seed.sql
```

### 3. Configure Environment
```bash
cp .env.example .env
# Edit .env with your database credentials
```

### 4. Configure Apache
Point your Apache `DocumentRoot` (or a VirtualHost) to the `/public` directory.

For XAMPP, copy the project to `htdocs/lms/` and access via `http://localhost/lms/public/`.

### 5. Set Permissions (Linux/macOS)
```bash
chmod -R 755 public/uploads/
```

---

## 🔑 Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Administrator | `admin` | `Admin@123` |
| Librarian | `librarian1` | `Lib@123` |
| Member | `member001` | `Member@123` |

> ⚠️ Change all default passwords immediately after first login.

---

## 🗄️ Database Schema

### Core Tables
- `users` — Authentication (admin, librarian, member roles)
- `members` — Member profiles and membership IDs
- `books` — Book catalog with inventory tracking
- `transactions` — Issue/return records with due dates
- `fines` — Fine calculation and payment records
- `audit_logs` — System activity audit trail

See [`database/schema.sql`](database/schema.sql) for the complete schema.

---

## 📋 Functional Requirements (SRS Summary)

| ID | Requirement |
|----|-------------|
| FR-01 to FR-06 | User authentication, RBAC, account lockout, audit logging |
| FR-07 to FR-12 | Book CRUD, real-time availability, cover image upload |
| FR-13 to FR-16 | Member registration, membership ID, borrowing history |
| FR-17 to FR-22 | Book issue/return, due dates, fine auto-calculation |
| FR-23 to FR-25 | Full-text search, availability filters |
| FR-26 to FR-28 | Reports, email reminders, PDF/Excel export |

---

## 🧪 Testing

Manual test cases are documented in [`tests/test_cases.md`](tests/test_cases.md) covering:
- Login/logout for all roles
- Book CRUD operations
- Issue and return workflows
- Fine calculation accuracy
- Edge cases (account lockout, max books per member, etc.)

---

## 📊 UML Diagrams (BCS-651 Syllabus)

All 8 required UML diagrams are documented in the Project Report:
1. Use Case Diagram
2. Class Diagram
3. Activity Diagram (Book Issue & Return)
4. Sequence Diagram
5. Collaboration Diagram
6. State Chart Diagram (Book lifecycle)
7. Component Diagram
8. Deployment Diagram

---

## 📜 Non-Functional Requirements

- **Performance**: Page load < 3 seconds; search results < 2 seconds for 50,000 books
- **Security**: HTTPS, bcrypt passwords, SQL injection & XSS protection, 30-min session timeout
- **Availability**: 99% uptime during library hours; daily automated DB backups
- **Usability**: Responsive design (768px+); intuitive enough for a new user within 15 minutes

---

## 📄 Documentation

| Document | Description |
|----------|-------------|
| [`docs/Synopsis.pdf`](docs/Synopsis.pdf) | Project synopsis with architecture and plan |
| [`docs/SRS.pdf`](docs/SRS.pdf) | IEEE 830 Software Requirements Specification |
| [`docs/ProjectReport.pdf`](docs/ProjectReport.pdf) | Full project report (all 9 chapters) |

---

## 🏫 Academic Information

| Field | Details |
|-------|---------|
| **University** | Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow |
| **Course** | Software Engineering Lab (BCS-651) |
| **Document Standard** | IEEE 830 SRS |
| **Date** | May 2026 |

---

## 📜 License

This project is developed for academic purposes under AKTU BCS-651. All rights reserved.
