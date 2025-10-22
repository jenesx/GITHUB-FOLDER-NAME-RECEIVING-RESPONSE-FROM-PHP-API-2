CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  password VARCHAR(255) NOT NULL,
  date_added DATETIME DEFAULT CURRENT_TIMESTAMP
);


-- username: admin & password: admin123
INSERT INTO users (username, firstname, lastname, is_admin, password)
VALUES (
  'admin',
  'Admin',
  'User',
  1,
  '$2y$10$YNoPKI/4O/4XfG0T6vJ0UOVX14C8b.N3D9WRaRr5C9N9gVZPGElRK'
);
