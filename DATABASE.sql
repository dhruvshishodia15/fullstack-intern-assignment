# Database Export SQL

## Run this SQL to manually create tables if migrations fail

```sql
CREATE DATABASE IF NOT EXISTS fullstack_db;
USE fullstack_db;

-- Create auth_user table
CREATE TABLE auth_user (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create teachers table (1-1 relationship with auth_user)
CREATE TABLE teachers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT UNIQUE NOT NULL,
  university_name VARCHAR(255) NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  year_joined INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES auth_user(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO auth_user (email, first_name, last_name, password) VALUES
('john@example.com', 'John', 'Doe', '$2y$10$yourhashedpasswordhere');

INSERT INTO teachers (user_id, university_name, gender, year_joined) VALUES
(1, 'Example University', 'Male', 2020);
```

## Insert Sample Data

```sql
-- Add test user
INSERT INTO auth_user (email, first_name, last_name, password) 
VALUES ('test@example.com', 'Test', 'User', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KUm');

-- Add associated teacher
INSERT INTO teachers (user_id, university_name, gender, year_joined)
VALUES (1, 'Test University', 'Male', 2022);
```

## Check Data

```sql
-- View all users with their teacher info
SELECT 
    u.id, u.email, u.first_name, u.last_name,
    t.university_name, t.gender, t.year_joined
FROM auth_user u
LEFT JOIN teachers t ON t.user_id = u.id;
```
