CREATE DATABASE IF NOT EXISTS mars356_draft;
USE mars356_draft;
-- A manifest keeps its original mass even if catalog weights change.
CREATE TABLE IF NOT EXISTS manifests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 destination VARCHAR(60) NOT NULL,
 cargo VARCHAR(255) NOT NULL,
 kg INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
