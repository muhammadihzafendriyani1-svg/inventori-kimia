CREATE TABLE chemicals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_senyawa VARCHAR(100),
  rumus VARCHAR(50),
  unsur_pembentuk VARCHAR(150),
  reaksi_pembentukan VARCHAR(255),
  keterangan TEXT,
  kegunaan TEXT,
  jumlah INT,
  satuan VARCHAR(20),
  lokasi VARCHAR(50),
  suhu_penyimpanan VARCHAR(50),
  tingkat_bahaya VARCHAR(20)
);

INSERT INTO chemicals (nama_senyawa, rumus, unsur_pembentuk, reaksi_pembentukan, keterangan, kegunaan, jumlah, satuan, lokasi, suhu_penyimpanan, tingkat_bahaya)
VALUES
('Metanol', 'CH3OH', 'Karbon (C), Hidrogen (H), Oksigen (O)', 'CO + 2H2 -> CH3OH', 'Cairan bening yang mudah terbakar dan beracun jika tertelan', 'Pelarut, bahan bakar, dan bahan baku formaldehida', 5, 'Liter', 'Lemari A', 'Suhu Ruangan', 'Sedang'),
('Asam Sulfat', 'H2SO4', 'Hidrogen (H), Sulfur (S), Oksigen (O)', 'SO3 + H2O -> H2SO4', 'Cairan kental yang sangat korosif dan melepas panas saat bercampur air', 'Bahan baku pupuk, cairan aki, dan pengolahan logam', 10, 'Liter', 'Rak B', 'Dingin (20°C)', 'Tinggi'),
('Natrium Klorida', 'NaCl', 'Natrium (Na), Klorin (Cl)', '2Na + Cl2 -> 2NaCl', 'Kristal putih yang mudah larut dalam air', 'Garam dapur, pengawet makanan, dan larutan infus', 3, 'Kg', 'Lemari C', 'Suhu Ruangan', 'Rendah'),
('Formaldehida', 'CH2O', 'Karbon (C), Hidrogen (H), Oksigen (O)', '2CH3OH + O2 -> 2CH2O + 2H2O', 'Gas berbau tajam, beracun, dan bersifat karsinogenik; larutannya disebut formalin', 'Bahan resin, disinfektan, dan pengawet spesimen', 2, 'Tabung', 'Lemari D', 'Pendingin (5°C)', 'Tinggi');
