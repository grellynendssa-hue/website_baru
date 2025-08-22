CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL
);

INSERT INTO users (nama, email) VALUES
('Andi', 'andi@example.com'),
('Budi', 'budi@example.com'),
('Citra', 'citra@example.com');
