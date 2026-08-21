CREATE DATABASE IF NOT EXISTS library_logbook_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_logbook_db;

CREATE TABLE IF NOT EXISTS staff_users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_staff_username (username),
  UNIQUE KEY uq_staff_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS visitor_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_name VARCHAR(150) NOT NULL,
  program VARCHAR(150) NOT NULL,
  year_level VARCHAR(50) NOT NULL,
  purpose ENUM('Study', 'Borrow Book') NOT NULL,
  visit_date DATE NOT NULL,
  visit_time TIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_visit_date (visit_date),
  KEY idx_purpose (purpose),
  KEY idx_program (program),
  KEY idx_created_at (created_at)
) ENGINE=InnoDB;
