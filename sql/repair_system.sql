CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 role ENUM('admin','tech'),
 fcm_token TEXT
);

CREATE TABLE jobs(
 id INT AUTO_INCREMENT PRIMARY KEY,
 serial VARCHAR(100),
 detail TEXT,
 status ENUM('new','accepted','closed'),
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);