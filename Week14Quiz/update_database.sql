
USE db_kedai;

-- Membuat tabel pengguna
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Owner', 'Admin', 'Kasir') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Menambahkan akun Owner, Admin, dan Kasir
INSERT INTO users (nama, username, password, role) VALUES
('Pemilik Kedai', 'owner', '$2y$12$SzUy0TiN53/Fu2tRdHcUEesaSwEph9IiWAAv4OHvMla3fTi2FEYXO', 'Owner'),
('Admin Kedai', 'admin', '$2y$12$Qi6XAJ2psuwj.tvcNyrKaO0flMdIIBk/qRJ3NvdWZ8ZG/wc3OJLBS', 'Admin'),
('Kasir Kedai', 'kasir', '$2y$12$kHBDllvW3w3g0sbWGnlTC.ehtHU6ZfYv6hHjWlDqrNvom4Vlru.3G', 'Kasir');

-- Menambahkan identitas pengguna pada transaksi
ALTER TABLE transaksi
ADD COLUMN user_id INT NULL AFTER nama_pelanggan;

-- Relasi transaksi dengan pengguna
ALTER TABLE transaksi
ADD INDEX idx_user_id (user_id);

ALTER TABLE transaksi
ADD CONSTRAINT fk_transaksi_user
FOREIGN KEY (user_id) REFERENCES users(id)
ON DELETE SET NULL
ON UPDATE CASCADE;
