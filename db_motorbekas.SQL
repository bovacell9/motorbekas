CREATE DATABASE db_motorbekas; 
USE db_motorbekas; -- Tabel data motor 
CREATE TABLE motor ( 
id_motor INT AUTO_INCREMENT PRIMARY KEY, 
merk VARCHAR(100), 
tipe VARCHAR(100), 
tahun INT, 
harga DECIMAL(12,2), 
stok INT 
); -- Tabel transaksi 
CREATE TABLE transaksi ( 
id_transaksi INT AUTO_INCREMENT PRIMARY KEY, 
id_motor INT, 
tanggal DATE, 
jumlah INT, 
total DECIMAL(12,2), 
FOREIGN KEY (id_motor) REFERENCES motor(id_motor) 
);