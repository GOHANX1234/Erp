-- OrbitERP Database Setup
-- Run this script in your MySQL/MariaDB database

CREATE DATABASE IF NOT EXISTS orbiterp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE orbiterp;

-- ─── USERS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,
  role        ENUM('Administrator','Manager','Employee','Viewer') DEFAULT 'Employee',
  is_active   TINYINT(1) DEFAULT 1,
  avatar      VARCHAR(10),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─── DEPARTMENTS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS departments (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  manager_id  INT,
  budget      DECIMAL(15,2) DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── EMPLOYEES ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS employees (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT,
  emp_code      VARCHAR(20) UNIQUE,
  department_id INT,
  job_title     VARCHAR(100),
  salary        DECIMAL(12,2),
  hire_date     DATE,
  status        ENUM('Active','On Leave','Inactive') DEFAULT 'Active',
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── INVOICES ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS invoices (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  invoice_no  VARCHAR(20) UNIQUE,
  client_name VARCHAR(150) NOT NULL,
  amount      DECIMAL(15,2) NOT NULL,
  due_date    DATE,
  status      ENUM('Draft','Sent','Pending','Paid','Overdue') DEFAULT 'Draft',
  notes       TEXT,
  created_by  INT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── EXPENSES ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS expenses (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  description VARCHAR(255),
  amount      DECIMAL(12,2),
  category    VARCHAR(100),
  dept_id     INT,
  expense_date DATE,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── PRODUCTS / INVENTORY ────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  sku         VARCHAR(50) UNIQUE,
  name        VARCHAR(200) NOT NULL,
  category    VARCHAR(100),
  stock       INT DEFAULT 0,
  min_stock   INT DEFAULT 0,
  unit_price  DECIMAL(12,2),
  status      ENUM('Available','Low','Critical','Out of Stock') DEFAULT 'Available',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─── CONTACTS / CRM ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS contacts (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  company     VARCHAR(150),
  name        VARCHAR(100),
  email       VARCHAR(150),
  phone       VARCHAR(30),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── DEALS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS deals (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  contact_id  INT,
  title       VARCHAR(200),
  value       DECIMAL(15,2),
  stage       ENUM('Discovery','Qualified','Proposal','Negotiation','Closed Won','Closed Lost') DEFAULT 'Discovery',
  probability INT DEFAULT 0,
  assigned_to INT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── PROJECTS ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS projects (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(200),
  team        VARCHAR(100),
  budget      DECIMAL(15,2),
  progress    INT DEFAULT 0,
  status      ENUM('Planning','On Track','Ahead','At Risk','Completed','On Hold') DEFAULT 'Planning',
  priority    ENUM('Low','Medium','High','Critical') DEFAULT 'Medium',
  deadline    DATE,
  lead_id     INT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── TASKS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS tasks (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  project_id  INT,
  title       VARCHAR(255),
  assigned_to INT,
  due_date    DATE,
  status      ENUM('Todo','In Progress','In Review','Done') DEFAULT 'Todo',
  priority    ENUM('Low','Medium','High','Critical') DEFAULT 'Medium',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── LEAVE REQUESTS ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS leave_requests (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT,
  type        VARCHAR(100),
  from_date   DATE,
  to_date     DATE,
  days        INT,
  status      ENUM('Pending','Approved','Declined') DEFAULT 'Pending',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── ACTIVITY LOG ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS activity_log (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT,
  action      VARCHAR(255),
  module      VARCHAR(50),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── SEED DATA ───────────────────────────────────────────────
INSERT INTO users (name, email, password, role, avatar) VALUES
  ('Alex Morgan', 'admin@orbiterp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'AM'),
  ('Sarah Mitchell', 'sarah@orbiterp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Manager', 'SM'),
  ('James Wilson', 'james@orbiterp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Employee', 'JW');
-- Default password for all seeded users: "password"

INSERT INTO departments (name, budget) VALUES
  ('Engineering', 1200000), ('Sales', 500000), ('Marketing', 300000),
  ('Finance', 200000), ('HR', 180000), ('Operations', 250000), ('Design', 150000);
