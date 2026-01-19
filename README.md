# Library Management System

A modern, full-featured Library Management System built with PHP and MySQL, designed for efficiency, security, and ease of use.

## 🚀 Key Features

### Core Management
- **Books**: Detailed inventory with validation (Published Year, Copies).
- **Members**: Integrated member profiles with mandatory 10-digit phone validation.
- **Borrow/Return**: Intelligent tracking using a centralized `due_date` system.
- **Reservations**: 
  - Only allowed for books that are fully borrowed.
  - Unlimited reservation queue support.
  - Prevents members from reserving books they already have or have already reserved.
- **Fines**: Automated tracking of overdue penalties and payment status.

### Advanced Capabilities
- **Duplicate Prevention**: Robust checks to ensure a member cannot borrow the same book twice simultaneously.
- **Dynamic Dashboard**: Real-time stats, interactive genre charts, and a refined "Recent Borrowings" preview.
- **Role-Based Access**: Specialized views for Admins and Staff.
- **Security**: 
  - **Password Strength**: Minimum 6-character requirement for all users.
  - **SQL Protection**: Full use of Prepared Statements across the system.
  - **Audit Trail**: Activity logging for every significant system action.

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Vanilla CSS with Modern Glassmorphism & Bootstrap 5
- **Icons**: Bootstrap Icons

## 📥 Installation

1. **Clone the Repository**:
   Download the project and extract it to your web server's root (e.g., `htdocs` in XAMPP).

2. **Database Setup**:
   - Start Apache and MySQL via XAMPP.
   - Go to `http://localhost/phpmyadmin` and create a database named `library_management`.
   - Import `database.sql` into the new database.

3. **Configuration**:
   Update `config.php` if your database credentials differ from the defaults.

4. **Login**:
   Access the system at `http://localhost/Library_Management_System/login.php`.

## 🔐 Default Access

- **Username**: `admin`
- **Password**: `admin`
- *Note: New passwords must be at least 6 characters long.*

## 📊 Database Schema

The system uses a clean relational schema with the following core tables:
- `users`: Accounts, passwords (hashed), and roles.
- `books`: Metadata and stock levels.
- `members`: Contact information and status.
- `borrow`: Loan history focused on `due_date` consistency.
- `reservations`: Active and historical hold requests.
- `fines`: Penalty records linked to borrows.
- `activity_logs`: Chronological system audit.

## 📄 License

This project is developed for educational purposes.
