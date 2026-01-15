CREATE DATABASE IF NOT EXISTS bookstore;
USE bookstore;

CREATE TABLE books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, price, description) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 10.99, 'Classic American novel'),
('To Kill a Mockingbird', 'Harper Lee', 12.99, 'Pulitzer Prize winning novel'),
('1984', 'George Orwell', 9.99, 'Dystopian social science fiction');