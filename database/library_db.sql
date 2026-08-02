-- =========================================================
--  MODERN LIBRARY MANAGEMENT SYSTEM - DATABASE
--  Import this file in phpMyAdmin (Import tab) or run in SQL tab
-- =========================================================
DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- ---------- USERS (admin / librarian / student) ----------
CREATE TABLE users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    member_code     VARCHAR(20) UNIQUE,                 -- unique member code
    full_name       VARCHAR(100) NOT NULL,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    email           VARCHAR(120) UNIQUE,
    password        VARCHAR(255) NOT NULL,              -- bcrypt hash
    role            ENUM('admin','librarian','student') NOT NULL DEFAULT 'student',
    profile_image   VARCHAR(255) DEFAULT 'default.png',
    status          ENUM('active','disabled') NOT NULL DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- CATEGORIES ----------
CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- BOOKS ----------
CREATE TABLE books (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    title             VARCHAR(200) NOT NULL,
    author            VARCHAR(150),                     -- writer
    isbn              VARCHAR(30),
    category_id       INT,
    photo             VARCHAR(255) DEFAULT 'book.png',
    page_count        INT DEFAULT 0,
    total_copies      INT DEFAULT 1,                    -- count
    available_copies  INT DEFAULT 1,                    -- real-time stock
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ---------- BORROWINGS (loans) ----------
CREATE TABLE borrowings (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    book_id      INT NOT NULL,
    user_id      INT NOT NULL,
    issue_date   DATE NOT NULL,
    due_date     DATE NOT NULL,
    return_date  DATE NULL,
    fine         DECIMAL(10,2) DEFAULT 0.00,
    status       ENUM('borrowed','returned') NOT NULL DEFAULT 'borrowed',
    FOREIGN KEY (book_id) REFERENCES books(id)  ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)  ON DELETE CASCADE
);

-- ---------- RESERVATIONS ----------
CREATE TABLE reservations (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    book_id       INT NOT NULL,
    user_id       INT NOT NULL,
    request_date  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status        ENUM('pending','approved','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------- SETTINGS (fine rate + loan length) ----------
CREATE TABLE settings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    fine_per_day  DECIMAL(10,2) DEFAULT 10.00,
    loan_days     INT DEFAULT 14
);
INSERT INTO settings (fine_per_day, loan_days) VALUES (10.00, 14);

-- ---------- SAMPLE CATEGORIES ----------
INSERT INTO categories (name) VALUES ('Fiction'), ('Science'), ('History'), ('Technology'), ('Children');

-- ---------- SAMPLE BOOKS ----------
INSERT INTO books (title, author, isbn, category_id, page_count, total_copies, available_copies)
VALUES
('ABC', 'John Writer', '978-0001', 1, 250, 3, 3),
('Clean Code', 'Robert C. Martin', '978-0132350884', 4, 464, 2, 2),
('A Brief History of Time', 'Stephen Hawking', '978-0553380163', 2, 212, 2, 2);