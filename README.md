# 🏪 Rental Management System

A web-based shop rental management system built with **PHP** and **MySQL**, designed for shop owners who manage multiple rental shops in a market. It handles tenant management, monthly billing, payment recording, receipts, ledgers, and reports — all through a secure, login-based interface.

---

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Installation & Setup](#installation--setup)
- [Default Login](#default-login)
- [How to Use](#how-to-use)
- [Database Schema](#database-schema)
- [Screenshots](#screenshots)
- [Author](#author)

---

## ✅ Features

- 🔐 Secure login system with bcrypt-encrypted passwords
- 🏬 Shop management (add, edit, delete, track vacant/occupied status)
- 👤 Tenant management (assign tenants to shops, track status)
- 🧾 Monthly bill generation with automatic previous dues calculation
- 💵 Payment recording — full or partial payments supported
- 🖨️ Printable payment receipts with receipt number
- 📒 Complete tenant ledger with running balance (debit/credit history)
- 📊 Reports — monthly collection summary & outstanding dues
- 📱 Responsive UI built with Bootstrap 5

---

## 🛠 Tech Stack

| Layer      | Technology          |
|------------|---------------------|
| Backend    | PHP 8.x (Plain PHP) |
| Database   | MySQL               |
| Frontend   | Bootstrap 5, Bootstrap Icons |
| Server     | Apache (XAMPP)      |

---

## 📁 Project Structure

```
rental_system/
│
├── config/
│   └── db.php                  # Database connection + session + auth guard
│
├── auth/
│   ├── login.php               # Login page
│   └── logout.php              # Session destroy + redirect
│
├── shops/
│   ├── index.php               # List all shops
│   ├── add.php                 # Add new shop
│   ├── edit.php                # Edit shop details
│   └── delete.php              # Delete shop
│
├── tenants/
│   ├── index.php               # List all tenants
│   ├── add.php                 # Add new tenant
│   ├── edit.php                # Edit tenant details
│   └── delete.php              # Delete tenant
│
├── bills/
│   ├── index.php               # List all bills
│   ├── generate.php            # Generate monthly bill
│   └── view.php                # View bill details + payment history
│
├── payments/
│   ├── record.php              # Record a payment
│   └── receipt.php             # View/print payment receipt
│
├── ledger/
│   └── index.php               # Full tenant ledger (debit/credit history)
│
├── reports/
│   └── index.php               # Monthly collection + outstanding dues reports
│
├── includes/
│   ├── header.php              # Sidebar + navbar layout
│   └── footer.php              # Closing HTML + Bootstrap JS
│
├── index.php                   # Root redirect to login
└── dashboard.php               # Main dashboard with live stats
```

---

## 📦 Requirements

- [XAMPP](https://www.apachefriends.org/) (PHP 8.x + MySQL + Apache)
- Web browser (Chrome, Firefox, Edge)
- Git (optional, for cloning)

---

## ⚙️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Rifaqajmal/rental-management-system.git
```

Or download the ZIP and extract it.

### 2. Move to XAMPP Directory

Copy the project folder into:

```
C:\xampp\htdocs\rental_system
```

Make sure the folder is named exactly **`rental_system`**.

### 3. Start XAMPP

Open **XAMPP Control Panel** and start:
- ✅ Apache
- ✅ MySQL

### 4. Create the Database

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **New** → name it `rental_system` → click **Create**
3. Select the `rental_system` database
4. Click the **SQL** tab
5. Paste and run the following:

```sql
CREATE DATABASE IF NOT EXISTS rental_system;
USE rental_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_number VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    monthly_rent DECIMAL(10,2) NOT NULL,
    status ENUM('vacant','occupied') DEFAULT 'vacant',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(150),
    cnic VARCHAR(20),
    joining_date DATE NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    shop_id INT NOT NULL,
    bill_month TINYINT NOT NULL,
    bill_year YEAR NOT NULL,
    rent_amount DECIMAL(10,2) NOT NULL,
    previous_dues DECIMAL(10,2) DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('unpaid','partial','paid') DEFAULT 'unpaid',
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    UNIQUE KEY unique_bill (tenant_id, bill_month, bill_year)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT NOT NULL,
    tenant_id INT NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash','bank_transfer','cheque') DEFAULT 'cash',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bill_id) REFERENCES bills(id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);
```

> ℹ️ A default admin account is seeded automatically when you run the app for the first time — see [Default Login](#default-login) below.

### 5. Run the Application

Open your browser and go to:

```
http://localhost/rental_system
```

---

## 🔐 Default Login

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `password` |

> ⚠️ Change your password immediately after first login. This is a demo credential for local/academic use only — never deploy this project publicly without changing it.

---

## 📖 How to Use

### 1. Add Shops
Go to **Shops → Add Shop**
- Enter shop number (e.g. `A-101`), description, and monthly rent
- Shops start as **Vacant** by default

### 2. Add Tenants
Go to **Tenants → Add Tenant**
- Select a vacant shop from the dropdown
- Fill in tenant details (name, phone, CNIC, joining date)
- Shop status automatically changes to **Occupied**

### 3. Generate Monthly Bills
Go to **Bills → Generate Bill**
- Select tenant, month, and year
- Previous unpaid dues are **automatically added** to the bill total
- System prevents duplicate bills for the same period

### 4. Record Payments
Go to **Payments → Record Payment** or click **Pay** on any bill
- Select the bill, enter amount (full or partial)
- Choose payment method (Cash / Bank Transfer / Cheque)
- Bill status updates automatically: `Unpaid → Partial → Paid`

### 5. Print Receipts
After recording a payment, you land on the **Receipt page**
- Click **Print Receipt** — sidebar hides automatically for clean printing
- Each receipt has a unique receipt number (e.g. `RCP-00001`)

### 6. View Tenant Ledger
Go to **Ledger** → select a tenant
- See complete debit/credit history with running balance
- Every bill (debit) and payment (credit) shown in chronological order
- Click **Print Ledger** for a clean printout

### 7. View Reports
Go to **Reports**
- Filter by month and year to see collection summary
- View KPI cards: Total Billed, Collected, Outstanding
- See all tenants with outstanding dues at the bottom
- Click **Print** for a printable report

---

## 🗄️ Database Schema

```
users          → System login accounts
shops          → Shop details and rent amounts
tenants        → Tenant info linked to shops
bills          → Monthly bills with dues calculation
payments       → Payment records linked to bills
```

**Relationships:**
- Each **tenant** belongs to one **shop**
- Each **bill** belongs to one **tenant** and one **shop**
- Each **payment** belongs to one **bill** and one **tenant**

---

## 👨‍💻 Author

**Rifaq Ajmal**
BS Computer Science — Semester 6
Department of Computer Science, UET Mardan

- GitHub: [@Rifaqajmal](https://github.com/Rifaqajmal)
- LinkedIn: [linkedin.com/in/rifaq-ajmal-4b5a513b3](https://www.linkedin.com/in/rifaq-ajmal-4b5a513b3)

---

## 📄 License

This project was developed as an academic assignment for the Web Design & Development course.

---

> Built with ❤️ using PHP, MySQL & Bootstrap 5
