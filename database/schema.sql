-- IT Support System - MySQL / MariaDB schema + بيانات تجريبية
-- التشغيل: phpMyAdmin > Import، أو من الترمنال:  mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS it_support
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE it_support;

DROP TABLE IF EXISTS ticket_updates;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  employee_id VARCHAR(20)  NOT NULL,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  department  VARCHAR(50)  NOT NULL,
  role        ENUM('employee','it') NOT NULL DEFAULT 'employee',
  password    VARCHAR(255) NOT NULL,           -- password_hash() مش plain text
  created_at  DATE NOT NULL DEFAULT (CURRENT_DATE),
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_employee_id (employee_id)
) ENGINE=InnoDB;

CREATE TABLE tickets (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title          VARCHAR(200) NOT NULL,
  user_id        INT UNSIGNED NULL,            -- صاحب التيكت (يبقى NULL لو اليوزر اتمسح)
  requester_name VARCHAR(100) NOT NULL,        -- نسخة من الاسم عشان التيكت يفضل ظاهر بعد مسح اليوزر
  category       ENUM('Hardware','Software','Network') NOT NULL,
  priority       ENUM('Low','Medium','High') NOT NULL,
  status         ENUM('Open','In Progress','Resolved','Closed') NOT NULL DEFAULT 'Open',
  description    TEXT NOT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_tickets_user (user_id),
  KEY idx_tickets_status (status),
  CONSTRAINT fk_tickets_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ticket_updates (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ticket_id  INT UNSIGNED NOT NULL,
  by_name    VARCHAR(100) NOT NULL,
  text       TEXT NOT NULL,
  note       VARCHAR(255) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_updates_ticket (ticket_id),
  CONSTRAINT fk_updates_ticket FOREIGN KEY (ticket_id) REFERENCES tickets (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- بيانات تجريبية ----------
-- الباسوردات متخزنة hash:  1234 للأول 5 + Ahmed Ali + Youssef،  و 12345678 للباقي
INSERT INTO users (id, employee_id, name, email, department, role, password, created_at) VALUES
 (1,  'EMP-1001', 'Ahmed Hassan',   'ahmed@company.com',       'IT',         'it',       '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-10'),
 (2,  'EMP-1002', 'Sara Mohamed',   'sara@company.com',        'HR',         'employee', '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-11'),
 (3,  'EMP-1003', 'Ali Rabie',      'ali@company.com',         'Finance',    'employee', '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-12'),
 (4,  'EMP-1004', 'Fatma Ali',      'fatma@company.com',       'Marketing',  'employee', '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-13'),
 (5,  'EMP-1005', 'Omar Khaled',    'omar@company.com',        'Sales',      'employee', '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-14'),
 (6,  'EMP-1006', 'Ahmed Ali',      'ahmedali@company.com',    'Operations', 'employee', '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-15'),
 (7,  'EMP-1007', 'Zeina Hesham',   'zeina@company.com',       'IT',         'it',       '$2y$10$LK9tmFl6Aex6D3MWog1e4uM26N6ZVFV7AYQNTy6UbpqwhPoO.mpaq', '2026-12-08'),
 (8,  'EMP-1008', 'Mohamed Soliman','mohamed@company.com',     'Operations', 'it',       '$2y$10$LK9tmFl6Aex6D3MWog1e4uM26N6ZVFV7AYQNTy6UbpqwhPoO.mpaq', '2026-12-08'),
 (9,  'EMP-1009', 'Omar Ibrahim',   'omaribrahim@company.com', 'Finance',    'it',       '$2y$10$LK9tmFl6Aex6D3MWog1e4uM26N6ZVFV7AYQNTy6UbpqwhPoO.mpaq', '2026-12-08'),
 (10, 'EMP-1010', 'Bavly Adel',     'bavly@company.com',       'Marketing',  'it',       '$2y$10$LK9tmFl6Aex6D3MWog1e4uM26N6ZVFV7AYQNTy6UbpqwhPoO.mpaq', '2026-12-08'),
 (11, 'EMP-1011', 'Hady Sherif',    'hady@company.com',        'HR',         'it',       '$2y$10$LK9tmFl6Aex6D3MWog1e4uM26N6ZVFV7AYQNTy6UbpqwhPoO.mpaq', '2026-12-08'),
 (12, 'EMP-1012', 'Somaya Elgamsy', 'somaya@company.com',      'Sales',      'it',       '$2y$10$LK9tmFl6Aex6D3MWog1e4uM26N6ZVFV7AYQNTy6UbpqwhPoO.mpaq', '2026-12-08'),
 (13, 'EMP-1013', 'Youssef Ibrahim','youssef@company.com',     'Sales',      'employee', '$2y$10$x7gQF4Z6pCt/.7M3pNdVUONjODNy57MaCbKjR/aGgZbA7XnMQZgBq', '2025-04-16');

INSERT INTO tickets (id, title, user_id, requester_name, category, priority, status, description, created_at) VALUES
 (98,  'Laptop is slow',         4,  'Fatma Ali',        'Hardware', 'High',   'In Progress', 'High CPU usage on startup.',      '2025-04-19 11:05:00'),
 (99,  'Email not syncing',      3,  'Ali Rabie',        'Software', 'Low',    'Resolved',    'Mobile mail sync delayed.',       '2025-04-19 14:22:00'),
 (100, 'Software installation',  13, 'Youssef Ibrahim',  'Software', 'Medium', 'Open',        'Need office tools installed.',    '2025-04-17 02:20:00'),
 (101, 'Printer not working',    2,  'Sara Mohamed',     'Hardware', 'Low',    'Resolved',    'Floor 2 printer offline.',        '2025-04-18 16:40:00'),
 (102, 'Network issue',          6,  'Ahmed Ali',        'Network',  'Medium', 'In Progress', 'VPN drops frequently.',           '2025-04-20 10:30:00'),
 (103, 'Email issue',            2,  'Sara Mohamed',     'Software', 'High',   'Open',        'Cannot send or receive emails.',  '2025-04-19 10:15:00');
