CREATE DATABASE IF NOT EXISTS sql_practice_app
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sql_practice_app;

CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(64) NOT NULL UNIQUE,
  display_name VARCHAR(120) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS attempt_tokens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL,
  label VARCHAR(120) DEFAULT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  expires_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_token_hash (token_hash),
  KEY idx_attempt_tokens_student (student_id),
  CONSTRAINT fk_attempt_tokens_student
    FOREIGN KEY (student_id) REFERENCES students (id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  prompt TEXT NOT NULL,
  model_sql TEXT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_by VARCHAR(120) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS query_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  question_id INT UNSIGNED NOT NULL,
  submitted_sql TEXT NOT NULL,
  is_valid_select TINYINT(1) NOT NULL DEFAULT 0,
  is_correct TINYINT(1) DEFAULT NULL,
  error_message TEXT DEFAULT NULL,
  row_count INT UNSIGNED NOT NULL DEFAULT 0,
  ip_address VARCHAR(45) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_attempts_student (student_id),
  KEY idx_attempts_question (question_id),
  CONSTRAINT fk_attempts_student
    FOREIGN KEY (student_id) REFERENCES students (id)
    ON DELETE CASCADE,
  CONSTRAINT fk_attempts_question
    FOREIGN KEY (question_id) REFERENCES questions (id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO students (student_id, display_name)
VALUES ('S1001', 'Demo Student')
ON DUPLICATE KEY UPDATE display_name = VALUES(display_name);

-- Demo token is: demo-token-001
-- This hash assumes app/config.php token_pepper is left as an empty string.
INSERT INTO attempt_tokens (student_id, token_hash, label)
SELECT id, SHA2('demo-token-001', 256), 'Demo attempt'
FROM students
WHERE student_id = 'S1001'
ON DUPLICATE KEY UPDATE label = VALUES(label);

INSERT INTO questions (title, prompt, model_sql, created_by)
VALUES (
  'Customers in London',
  'Return the customer_name and city for all customers based in London.',
  'SELECT customer_name, city FROM customers WHERE city = ''London''',
  'seed'
);
