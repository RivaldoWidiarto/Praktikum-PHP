CREATE DATABASE db_praktikum;
USE db_praktikum;

CREATE TABLE matakuliah (
kode_mk VARCHAR (10) PRIMARY KEY,
nama_mk VARCHAR (100),
sks INT,
semester INT,
jenis ENUM ('Wajib','Pilihan'),
dosen_pengampu VARCHAR (50)
);

INSERT INTO matakuliah (kode_mk,nama_mk,sks,semester,jenis,dosen_pengampu) VALUES
('PP123','Pendidikan Pancasila','2','3','Pilihan','Lebron James'),
('KD745','Komputer Desain Grafis','3','2','Wajib','Barrack Obama'),
('TM639','Teknologi Multimedia','2','1','Wajib','Jordan Poole'),
('MD471','Matematika Diskrit','3','1','Wajib','Luthfi Halimawan'),
('SP198','Sistem Paradigma','2','2','Pilihan','Emma Stone'),
('PJ458','Praktikum Jaringan Komputer','2','2','Pilihan','Alia Adelia'),
('SO123','Sistem Operasi','3','3','Wajib','Ryan Gosling'),
('PW668','Pemrograman Web','3','3','Wajib','Ryan Reynolds');

SELECT * FROM matakuliah;