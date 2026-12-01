# Personal Finance

A personal finance management system developed to help users track income, expenses, and categories in a simple, organized, and secure way.

**Version:** `v1.2.2`

---

## 📸 Preview

![Dashboard](docs/images/dashboard.png)

---

## 📖 About the Project

**Personal Finance** is a web application designed to simplify personal financial management.

The system allows users to record their income and expenses, organize transactions by categories, and monitor their financial situation through an interactive dashboard.

The project was developed with a focus on:

- Financial organization
- Security
- Ease of use
- Clean architecture
- Development best practices

---

## ✨ Features

### 🔐 Authentication

- User registration
- Login and logout
- Route protection
- Session management
- Password changes
- Profile editing

### 💰 Income Management

- Create income records
- List income transactions
- Edit income records
- Delete income records
- Assign income to categories
- Record dates and descriptions

### 💸 Expense Management

- Create expense records
- List expense transactions
- Edit expense records
- Delete expense records
- Assign expenses to categories
- Record dates and descriptions

### 📂 Categories

- Create categories
- List categories
- Edit categories
- Delete categories
- Separate income and expense categories

### 📊 Dashboard

- Total income
- Total expenses
- Current balance
- Financial overview
- Monthly financial evolution charts organized by period

---

## 🛠️ Technologies

### Backend

- PHP
- MySQL

### Frontend

- HTML5
- CSS3
- Tailwind CSS
- JavaScript
- Ionicons

### Architecture

- MVC (Model-View-Controller)
- Routing system
- Controllers
- Models
- Middleware
- Authentication system
- CSRF protection

---

## 📋 Requirements

Before running the project, make sure you have:

- PHP `8.x` or higher
- MySQL `8.x` or compatible
- Apache
- XAMPP, Laragon, or an equivalent environment
- A modern web browser (Chrome recommended)

---

## 🚀 Installation

### 1. Clone the Repository

Clone the project directly into your local server directory (e.g., `htdocs` in XAMPP or `www` in Laragon):

```bash
git clone https://github.com/agiabudomz/personal-finance.git
```

### 2. Navigate to the Project Directory

```bash
cd personal-finance
```

### 3. Import the Database (Required)

**Importing the provided SQL database is mandatory before running the application.**

The database file is available at:

```text
databases/personalfinance_db_v1.2.0.sql
```

You can import it using phpMyAdmin or another MySQL database management tool.

This file contains the database structure and initial data required by Personal Finance `v1.2.0`.

### 4. Configure Environment Variables

Create a `.env` file in the project root directory and configure your application and database credentials:

```env
# Application Setup
APP_NAME="Personal Finance"
APP_URL=http://localhost/personal-finance/
APP_DEV=yes # Set to "no" to disable development mode

# Database Credentials
DB_HOST=localhost
DB_DATABASE=db_personalfinance
DB_USERNAME=root
DB_PASSWORD=""
```

Make sure the `DB_DATABASE` value matches the database name used when importing the SQL file.

### 5. Start the Server

Open your control panel (XAMPP / Laragon) and start the following services:

- **Apache**
- **MySQL**

Once everything is configured, access the application through your browser.

---

## 📁 Project Structure

```text
personal-finance/
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Middleware/
│   ├── Views/
│   └── ...
│
├── assets/
├── databases/
├── docs/
├── node_modules/
├── routes/
├── storage/
├── vendor/
│
├── .env
├── .env.example
├── .htaccess
├── composer.json
├── composer.lock
├── index.php
├── package-lock.json
├── package.json
└── README.md
```

---

## 🔒 Security

The project includes security mechanisms designed to protect user data and application access.

These include:

- User authentication
- Route protection
- Authentication middleware
- CSRF protection
- Data sanitization and validation
- Session management
- Secure password storage
- Restricted area protection

---

## 👨‍💻 Author

Developed by **Agi Dev**.

---

## 📄 License

This project is available under the license defined in this repository.
