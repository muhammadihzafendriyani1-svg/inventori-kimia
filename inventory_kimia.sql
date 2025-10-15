CREATE TABLE chemicals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_senyawa VARCHAR(100),
  rumus VARCHAR(50),
  jumlah INT,
  satuan VARCHAR(20),
  lokasi VARCHAR(50),
  suhu_penyimpanan VARCHAR(50),
  tingkat_bahaya VARCHAR(20)
);

INSERT INTO chemicals (nama_senyawa, rumus, jumlah, satuan, lokasi, suhu_penyimpanan, tingkat_bahaya)
VALUES
('Metanol', 'CH3OH', 5, 'Liter', 'Lemari A', 'Suhu Ruangan', 'Sedang'),
('Asam Sulfat', 'H2SO4', 10, 'Liter', 'Rak B', 'Dingin (20°C)', 'Tinggi'),
('Natrium Klorida', 'NaCl', 3, 'Kg', 'Lemari C', 'Suhu Ruangan', 'Rendah'),
('Formaldehida', 'CH2O', 2, 'Tabung', 'Lemari D', 'Pendingin (5°C)', 'Tinggi');
