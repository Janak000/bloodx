-- BloodX database schema (MySQL 5.7+ / MariaDB 10.3+ / TiDB)
-- Import this file into the database configured by DB_NAME.

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_info (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  admin_username VARCHAR(80) NOT NULL,
  admin_password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_admin_username (admin_username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS blood (
  blood_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  blood_group VARCHAR(5) NOT NULL,
  PRIMARY KEY (blood_id),
  UNIQUE KEY uniq_blood_group (blood_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS donor_details (
  donor_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  donor_name VARCHAR(120) NOT NULL,
  donor_number VARCHAR(40) NOT NULL,
  donor_mail VARCHAR(190) DEFAULT NULL,
  donor_age INT DEFAULT NULL,
  donor_gender VARCHAR(20) DEFAULT NULL,
  donor_blood VARCHAR(5) NOT NULL,
  donor_address VARCHAR(255) DEFAULT NULL,
  latitude DECIMAL(10, 7) DEFAULT NULL,
  longitude DECIMAL(10, 7) DEFAULT NULL,
  last_donation_date DATE DEFAULT NULL,
  availability_score TINYINT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (donor_id),
  KEY idx_donor_blood (donor_blood)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS hospitals (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(160) NOT NULL,
  address VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reservation (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  hospital_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED DEFAULT NULL,
  user_name VARCHAR(120) NOT NULL,
  user_phone VARCHAR(40) NOT NULL,
  reservation_date VARCHAR(40) NOT NULL,
  blood_group VARCHAR(5) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  seen TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_reservation_user (user_id),
  KEY idx_reservation_hospital (hospital_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_notifications (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED DEFAULT NULL,
  title VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  seen TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_notification_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_query (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  query_name VARCHAR(120) NOT NULL,
  query_mail VARCHAR(190) NOT NULL,
  query_number VARCHAR(190) DEFAULT NULL,
  query_message TEXT NOT NULL,
  query_status TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO blood (blood_group) VALUES
  ('A+'), ('A-'), ('B+'), ('B-'), ('AB+'), ('AB-'), ('O+'), ('O-')
ON DUPLICATE KEY UPDATE blood_group = VALUES(blood_group);

-- Change this password before going live.
INSERT INTO admin_info (admin_username, admin_password) VALUES ('admin', 'admin123')
ON DUPLICATE KEY UPDATE admin_password = VALUES(admin_password);

INSERT INTO hospitals (name, address, phone) VALUES
  ('Patan Hospital', 'Lagankhel, Lalitpur', '+977 1 5522266'),
  ('Bir Hospital', 'Mahaboudha, Kathmandu', '+977 1 4221119'),
  ('Teaching Hospital', 'Maharajgunj, Kathmandu', '+977 1 4412505');
