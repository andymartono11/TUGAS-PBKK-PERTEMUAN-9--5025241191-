INSERT INTO mahasiswa (nrp, nama, prodi) VALUES
('5025240001', 'Alya Pratama', 'Informatika'),
('5025240002', 'Raka Wijaya', 'Informatika');

INSERT INTO mata_kuliah (kode, nama, sks) VALUES
('PBKK', 'Pemrograman Berbasis Kerangka Kerja', 3),
('JARKOM', 'Jaringan Komputer', 3),
('BASDAT', 'Basis Data', 3);

INSERT INTO krs (mahasiswa_id, mata_kuliah_kode, semester) VALUES
(1, 'PBKK', '2026 Ganjil'),
(1, 'JARKOM', '2026 Ganjil'),
(2, 'BASDAT', '2026 Ganjil');