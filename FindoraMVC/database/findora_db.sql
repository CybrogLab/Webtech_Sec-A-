-- Findora production-style academic schema (no demo users, items or claims).
-- Before importing over an older installation, back up and recreate lost_and_found_db.
CREATE DATABASE IF NOT EXISTS lost_and_found_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lost_and_found_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_code VARCHAR(20) DEFAULT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(25) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('owner','finder','officer','moderator') NOT NULL,
  status ENUM('active','pending','suspended') NOT NULL DEFAULT 'active',
  source_type VARCHAR(30) DEFAULT NULL,
  source_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_source (source_type, source_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS owners (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(25) NOT NULL,
  country VARCHAR(60) NOT NULL DEFAULT 'Bangladesh',
  city VARCHAR(80) NOT NULL DEFAULT '',
  profile_picture VARCHAR(255) NOT NULL DEFAULT '',
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_owner_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS finders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(25) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_finder_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lost_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_code VARCHAR(20) DEFAULT NULL UNIQUE,
  item_name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  date_lost DATE NOT NULL,
  location VARCHAR(180) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'Searching',
  owner_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lost_name (item_name),
  INDEX idx_lost_category (category),
  INDEX idx_lost_owner (owner_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS found_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_code VARCHAR(20) DEFAULT NULL UNIQUE,
  finder_id INT NOT NULL,
  item_name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  date_found DATE NOT NULL,
  location VARCHAR(180) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  item_location VARCHAR(40) NOT NULL DEFAULT 'With Finder',
  status VARCHAR(40) NOT NULL DEFAULT 'Active',
  received_by INT DEFAULT NULL,
  received_at DATETIME DEFAULT NULL,
  intake_notes TEXT DEFAULT NULL,
  storage_location VARCHAR(180) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_found_name (item_name),
  INDEX idx_found_category (category),
  INDEX idx_found_status (status),
  INDEX idx_found_finder (finder_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS officer_applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  application_code VARCHAR(20) DEFAULT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(25) NOT NULL,
  employee_id VARCHAR(60) NOT NULL UNIQUE,
  org_name VARCHAR(150) NOT NULL,
  org_type ENUM('school','college','university') NOT NULL,
  designation VARCHAR(100) NOT NULL,
  org_address TEXT NOT NULL,
  document_path VARCHAR(255) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  requested_role VARCHAR(30) NOT NULL DEFAULT 'officer',
  status ENUM('pending','approved','rejected','needs-info') NOT NULL DEFAULT 'pending',
  verification_result VARCHAR(30) DEFAULT 'unverified',
  decision VARCHAR(30) DEFAULT 'pending',
  notes TEXT,
  reviewed_by INT DEFAULT NULL,
  reviewed_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS claims (
  id INT AUTO_INCREMENT PRIMARY KEY,
  claim_code VARCHAR(20) DEFAULT NULL UNIQUE,
  found_item_id VARCHAR(100) NOT NULL,
  owner_id INT NOT NULL,
  owner_user_id INT NOT NULL,
  lost_item_id INT DEFAULT NULL,
  proof_file VARCHAR(255) DEFAULT NULL,
  additional_info TEXT NOT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Pending',
  dispute_type VARCHAR(50) DEFAULT NULL,
  review_notes TEXT,
  decision_reason TEXT,
  reviewed_by VARCHAR(100) DEFAULT NULL,
  reviewed_role VARCHAR(30) DEFAULT NULL,
  description_match_score DECIMAL(5,2) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_claim_status (status),
  INDEX idx_claim_found_item (found_item_id),
  INDEX idx_claim_owner (owner_id),
  INDEX idx_claim_owner_user (owner_user_id),
  INDEX idx_claim_lost_item (lost_item_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS handovers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_code VARCHAR(30) NOT NULL,
  claim_id INT NOT NULL,
  owner_id INT NOT NULL,
  recipient_name VARCHAR(100) NOT NULL,
  recipient_email VARCHAR(150) NOT NULL,
  location VARCHAR(180) NOT NULL,
  handover_date DATE NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'Completed',
  completed_by INT NOT NULL,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_handover_claim (claim_id),
  INDEX idx_handover_item (item_code)
) ENGINE=InnoDB;

-- Completed items leave found_items and are preserved here for Moderator history.
CREATE TABLE IF NOT EXISTS item_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  original_found_id INT NOT NULL,
  item_code VARCHAR(20) NOT NULL,
  finder_id INT NOT NULL,
  item_name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  date_found DATE NOT NULL,
  found_location VARCHAR(180) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  item_location VARCHAR(40) NOT NULL DEFAULT 'Handed to Owner',
  received_by INT DEFAULT NULL,
  received_at DATETIME DEFAULT NULL,
  intake_notes TEXT DEFAULT NULL,
  storage_location VARCHAR(180) DEFAULT NULL,
  owner_id INT NOT NULL,
  owner_user_id INT NOT NULL,
  recipient_name VARCHAR(100) NOT NULL,
  recipient_email VARCHAR(150) NOT NULL,
  claim_code VARCHAR(20) NOT NULL,
  handover_location VARCHAR(180) NOT NULL,
  handover_date DATE NOT NULL,
  completed_by INT NOT NULL,
  completion_notes TEXT,
  completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_history_item (item_code),
  INDEX idx_history_claim (claim_code),
  INDEX idx_history_owner (owner_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  report_code VARCHAR(20) DEFAULT NULL UNIQUE,
  reporter_id INT DEFAULT NULL,
  item_code VARCHAR(30) DEFAULT NULL,
  report_type VARCHAR(60) NOT NULL,
  reason TEXT NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'New',
  reviewed_by VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(120) NOT NULL UNIQUE,
  setting_value TEXT NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_role VARCHAR(30) NOT NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(50) DEFAULT NULL,
  entity_code VARCHAR(50) DEFAULT NULL,
  details TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_log_action (action),
  INDEX idx_log_created (created_at)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (category_name, description) VALUES
('Electronics','Phones, laptops and electronic devices'),
('Wallet','Wallets and purses'),
('Bag','Backpacks and bags'),
('Books','Books and notebooks'),
('Clothing','Clothes and accessories'),
('Documents','Cards and important papers'),
('Accessories','Watches, keys and accessories'),
('Other','Other belongings');

-- Intentionally no demo accounts, items, claims or handover records are inserted.
