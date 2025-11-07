-- Create database and tables for Quiz App
CREATE DATABASE IF NOT EXISTS quiz_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quiz_app;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT NOT NULL,
  question TEXT NOT NULL,
  op1 VARCHAR(255) NOT NULL,
  op2 VARCHAR(255) NOT NULL,
  op3 VARCHAR(255) DEFAULT NULL,
  op4 VARCHAR(255) DEFAULT NULL,
  answer VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  subject_id INT NOT NULL,
  score INT NOT NULL,
  taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_subject (user_id, subject_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Sample subjects
INSERT IGNORE INTO subjects (id, name) VALUES (1, 'PHP'), (2, 'DBMS'), (3, 'C Programming');

-- Sample questions
INSERT INTO questions (subject_id, question, op1, op2, op3, op4, answer) VALUES
(1, 'Which function is used to start a session in PHP?', 'session_start()', 'start_session()', 'session_begin()', 'init_session()', 'session_start()'),
(1, 'Which symbol is used to access variables in PHP?', '$', '@', '%', '&', '$'),
(1, 'Which PHP function is used to include a file and show error on failure?', 'include', 'require', 'include_once', 'require_once', 'require'),
(2, 'Which normal form removes partial dependency?', '1NF', '2NF', '3NF', 'BCNF', '2NF'),
(2, 'What does SQL stand for?', 'Structured Query Language', 'Simple Query Language', 'Sequential Query Language', 'Standard Query Language', 'Structured Query Language'),
(2, 'Which command is used to remove rows from a table?', 'DELETE', 'REMOVE', 'DROP', 'TRUNCATE', 'DELETE'),
(3, 'Which header file is needed for printf in C?', 'stdio.h', 'conio.h', 'string.h', 'stdlib.h', 'stdio.h'),
(3, 'Which operator is used for logical AND in C?', '&', '&&', '|', '||', '&&'),
(3, 'Which function stops program execution?', 'stop()', 'exit()', 'end()', 'quit()', 'exit()');
