# CARPENTRY WORKSHOP Management System (PHP & MySQL)

A procedural **PHP & MySQL** web application for managing carpentry workshop clients, projects, carpenters, inventory, invoices, and user login authentication.

---

## 🔑 Login Credentials

- **Username:** `admin`
- **Password:** `admin123`

---

## 📁 File Structure

- `login.php` - Secure user login screen with session authentication.
- `logout.php` - Session destroy and logout handler.
- `index.php` - Workshop Dashboard with summary metrics & recent jobs.
- `customers.php` - Client directory & registration management.
- `projects.php` - Carpentry projects, assigned staff, cost estimates (in GH₵) & job tracking.
- `staff.php` - Carpenter roster, hourly rates (in GH₵/hr), and staff profiles.
- `materials.php` - Lumber & hardware inventory with low-stock alerts and pricing in GH₵.
- `invoices.php` - Client billing in GH₵, payment recording, and balance tracking.
- `db_connect.php` - Procedural MySQLi database connection setup.
- `header.php` & `footer.php` - Page template headers with authentication guards, navigation, and footers.
- `style.css` - Clean, responsive CSS stylesheet.
- `carpentry_db.sql` - Full database schema (including `users` table) and seed data.

---

## 🚀 How to Run locally with XAMPP / WAMP / MAMP

### Step 1: Install XAMPP
Download and install [XAMPP](https://www.apachefriends.org/) (or WAMP / MAMP).

### Step 2: Copy Project Files
Copy all project files into your local web server document root directory:
- **XAMPP (Windows):** `C:\xampp\htdocs\carpentry\`
- **XAMPP (macOS):** `/Applications/XAMPP/htdocs/carpentry/`

### Step 3: Setup MySQL Database
1. Start **Apache** and **MySQL** in your XAMPP Control Panel.
2. Open **phpMyAdmin** in your web browser: `http://localhost/phpmyadmin/`
3. Click **New** and create a database named: `carpentry_db`
4. Select `carpentry_db`, go to the **Import** tab, choose `carpentry_db.sql`, and click **Go**.

### Step 4: Access Application
Open your web browser and navigate to:
`http://localhost/carpentry/login.php`

Log in using `admin` / `admin123`.

---

## 🛠 Database Schema Summary

The database consists of 6 relational tables:
1. `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`)
2. `customers` (`id`, `full_name`, `email`, `phone`, `address`, `notes`)
3. `staff` (`id`, `name`, `role`, `phone`, `hourly_rate`, `hire_date`, `status`)
4. `projects` (`id`, `customer_id`, `job_title`, `description`, `assigned_staff_id`, `status`, `estimated_cost`, `start_date`, `completion_date`)
5. `materials` (`id`, `name`, `category`, `quantity`, `unit`, `unit_price`, `reorder_level`, `location`)
6. `invoices` (`id`, `invoice_number`, `project_id`, `customer_id`, `total_amount`, `paid_amount`, `status`, `issue_date`, `due_date`)
