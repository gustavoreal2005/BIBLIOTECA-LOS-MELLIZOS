-- SQL: esquema para Biblioteca de mi Ciudad
CREATE DATABASE IF NOT EXISTS biblioteca_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca_db;

-- Autores
CREATE TABLE author (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

-- Libros
CREATE TABLE book (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author_id INT,
  cover VARCHAR(255),
  status ENUM('disponible','prestado','en_biblioteca','devuelto') DEFAULT 'disponible',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES author(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Usuarios (lectores)
CREATE TABLE user_lector (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Prestamos
CREATE TABLE loan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT NOT NULL,
  user_id INT NOT NULL,
  start_date DATE NOT NULL,
  due_date DATE,
  return_date DATE,
  state ENUM('prestado','devuelto','en_biblioteca') DEFAULT 'prestado',
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (book_id) REFERENCES book(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES user_lector(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Datos de ejemplo
INSERT INTO author (name) VALUES ('Gabriel García Márquez'), ('Mario Vargas Llosa'), ('Isabel Allende');

INSERT INTO book (title, author_id, cover, status) VALUES
('Cien años de soledad', 1, '', 'disponible'),
('La ciudad y los perros', 2, '', 'disponible'),
('La casa de los espíritus', 3, '', 'disponible');

INSERT INTO user_lector (name, email, phone) VALUES
('Juan Perez', 'juan@example.com', '999111222'),
('María López', 'maria@example.com', '988333444');

select * from author;
