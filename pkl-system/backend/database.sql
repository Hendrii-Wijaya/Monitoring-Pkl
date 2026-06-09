CREATE DATABASE IF NOT EXISTS pkl_system;
USE pkl_system;

DROP TABLE IF EXISTS journals;
DROP TABLE IF EXISTS attendances;
DROP TABLE IF EXISTS internships;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('guru', 'siswa') NOT NULL,
    jurusan VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE internships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE attendances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('check_in', 'check_out') NOT NULL,
    location_address TEXT NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    status ENUM('hadir', 'telat') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE journals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity TEXT NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    status ENUM('pending', 'approved', 'revisi') DEFAULT 'pending',
    teacher_comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================
-- DATA GURU
-- =====================
INSERT INTO users (name, username, password, role) VALUES 
('Bapak Guru', 'guru', '123456', 'guru');

-- =====================
-- DATA SISWA
-- =====================
INSERT INTO users (name, username, password, role, jurusan) VALUES 
('Rianti', 'rianti', '123456', 'siswa', 'TKJ'),
('Azuan', 'azuan', '123456', 'siswa', 'TKJ'),
('Wahyu', 'wahyu', '123456', 'siswa', 'TKJ'),
('Difki', 'difki', '123456', 'siswa', 'TKJ'),
('Firras', 'firras', '123456', 'siswa', 'TKJ'),
('Rayhan', 'rayhan', '123456', 'siswa', 'TKJ');

-- =====================
-- DATA TEMPAT MAGANG
-- =====================
INSERT INTO internships (user_id, company_name, address, status) VALUES 
(2, 'Tempat Magang Rianti', 'Gg. Sakura No.12, Bancang, Kec. Merakurak, Tuban', 'approved'),
(3, 'Tempat Magang Azuan', 'Jl. Raya Tuban-Semarang Km18, Temaji, Kec. Jenu, Tuban', 'approved'),
(4, 'Tempat Magang Wahyu', 'Jl. Soekarno Hatta No.88, Kec. Jenu, Tuban', 'approved'),
(5, 'Tempat Magang Difki', 'Jl. Raya Tuban-Semarang Km18, Temaji, Kec. Jenu, Tuban', 'approved'),
(6, 'Tempat Magang Firras', 'Jl. Kartini No.2, Kutorejo, Kec. Tuban, Tuban', 'approved'),
(7, 'Tempat Magang Rayhan', 'Jl. Kartini No.2, Kutorejo, Kec. Tuban, Tuban', 'approved');
