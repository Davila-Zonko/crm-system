# CMR APP — Setup Guide

## Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10.4+
- A web server (Apache / Nginx) or PHP built-in server

## Installation Steps

### 1. Place Files
Copy the `cmr_app/` folder into your web server's document root.
- Apache: `htdocs/cmr_app/` or `www/cmr_app/`
- Nginx: `/var/www/html/cmr_app/`

### 2. Create the Database
Open your MySQL client (phpMyAdmin, TablePlus, or CLI) and run:

```sql
SOURCE /path/to/cmr_app/config/schema.sql;
```

Or paste the contents of `config/schema.sql` directly.

### 3. Configure Database Connection
Edit `config/database.php` and update:

```php
define('DB_HOST', 'localhost');   // Your MySQL host
define('DB_NAME', 'cmr_app');     // Database name
define('DB_USER', 'root');        // MySQL username
define('DB_PASS', '');            // MySQL password
```

### 4. Run the App

**With PHP built-in server (quick test):**
```bash
cd cmr_app
php -S localhost:8000
```
Then open: http://localhost:8000

**With Apache/Nginx:** Point your virtual host root to the `cmr_app/` folder.

---

## Default Admin Account

| Field    | Value              |
|----------|--------------------|
| Email    | admin@cmrapp.com   |
| Password | Admin@1234         |

> Change this password immediately after first login via the database.

---

## Features

| Screen             | URL                     |
|--------------------|-------------------------|
| Login              | /login.php              |
| Sign Up            | /signup.php             |
| Dashboard          | /dashboard.php          |
| Customer List      | /customers.php          |
| Add/Edit Customer  | /customer_form.php      |
| Customer Details   | /customer_details.php   |
| Interaction Logs   | /interactions.php       |
| Reports            | /reports.php            |

---

## Security Features

- Passwords hashed with bcrypt (cost 12)
- PDO prepared statements (SQL injection protection)
- `htmlspecialchars()` output escaping (XSS protection)
- Session regeneration on login (session fixation protection)
- Server-side input validation on all forms

---

## File Structure

```
cmr_app/
├── config/
│   ├── database.php       # DB connection (PDO)
│   └── schema.sql         # Database schema & seed
├── includes/
│   ├── auth.php           # Auth helpers & session utilities
│   ├── header.php         # Page header / navigation
│   └── footer.php         # Page footer
├── actions/
│   ├── logout.php         # Logout handler
│   └── delete_customer.php
├── index.php              # Entry point redirect
├── login.php              # Sign in page
├── signup.php             # Create account page
├── dashboard.php          # Main dashboard
├── customers.php          # Customer list
├── customer_form.php      # Add / edit customer
├── customer_details.php   # Customer profile & history
├── interactions.php       # Interaction logs
└── reports.php            # Analytics & reports
```
