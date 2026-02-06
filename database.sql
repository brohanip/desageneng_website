-- Database: desageneng

-- Tabel admin
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Default admin account (ubah setelah import ke server/localhost)
INSERT INTO admin (username, password) VALUES ('admin', MD5('CHANGE_ME'));

-- Tabel kategori_umkm
CREATE TABLE IF NOT EXISTS kategori_umkm (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

INSERT INTO kategori_umkm (nama) VALUES ('Makanan'), ('Kerajinan'), ('Minuman');

-- Tabel umkm
CREATE TABLE IF NOT EXISTS umkm (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  gambar VARCHAR(255),
  deskripsi TEXT,
  kontak VARCHAR(50),
  kategori_id INT DEFAULT NULL,
  lat DECIMAL(10,8) DEFAULT NULL,
  lng DECIMAL(11,8) DEFAULT NULL,
  FOREIGN KEY (kategori_id) REFERENCES kategori_umkm(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel umkm_gambar (banyak gambar per UMKM)
CREATE TABLE IF NOT EXISTS umkm_gambar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  umkm_id INT NOT NULL,
  gambar VARCHAR(255) NOT NULL,
  FOREIGN KEY (umkm_id) REFERENCES umkm(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel berita
CREATE TABLE IF NOT EXISTS berita (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT,
  gambar VARCHAR(255),
  tanggal DATE
) ENGINE=InnoDB;

-- Tabel berita_gambar (banyak gambar per berita)
CREATE TABLE IF NOT EXISTS berita_gambar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  berita_id INT NOT NULL,
  gambar VARCHAR(255) NOT NULL,
  FOREIGN KEY (berita_id) REFERENCES berita(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel galeri
CREATE TABLE IF NOT EXISTS galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100),
  file VARCHAR(255),
  tipe ENUM('foto','video') DEFAULT 'foto',
  tanggal DATE
) ENGINE=InnoDB;

-- Tabel galeri_file (banyak file per galeri)
CREATE TABLE IF NOT EXISTS galeri_file (
  id INT AUTO_INCREMENT PRIMARY KEY,
  galeri_id INT NOT NULL,
  file VARCHAR(255) NOT NULL,
  tipe ENUM('foto','video') DEFAULT 'foto',
  FOREIGN KEY (galeri_id) REFERENCES galeri(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel profil
CREATE TABLE IF NOT EXISTS profil (
  id INT AUTO_INCREMENT PRIMARY KEY,
  visi TEXT,
  misi TEXT,
  sejarah TEXT,
  struktur TEXT,
  sambutan TEXT,
  peta TEXT,
  kontak TEXT,
  hero VARCHAR(255),
  background VARCHAR(255),
  lat DECIMAL(10,8) DEFAULT NULL,
  lng DECIMAL(11,8) DEFAULT NULL,
  jumlah_penduduk INT DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO profil (visi, misi, sejarah, struktur, sambutan, peta, kontak, hero, background) VALUES (
  'Menjadi desa yang maju, mandiri, dan berdaya saing.',
  'Meningkatkan kesejahteraan masyarakat; Mengembangkan potensi lokal; Meningkatkan pelayanan publik',
  'Desa Geneng berdiri sejak tahun 1920, dikenal sebagai desa agraris dengan potensi UMKM dan wisata lokal.',
  'Kepala Desa: Budi Santoso; Sekretaris: Siti Aminah; Bendahara: Agus Prasetyo',
  'Selamat datang di website resmi Desa Geneng!',
  'https://www.google.com/maps/embed?...',
  'Alamat: Jl. Raya Geneng No. 1, Geneng, Kec. Geneng, Kab. Ngawi\nEmail: info@desageneng.id\nTelepon: 0351-123456',
  'hero.jpg',
  'background.jpg'
);

-- Tabel fasilitas (dulu vaselitas)
CREATE TABLE IF NOT EXISTS fasilitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  gambar VARCHAR(255),
  deskripsi TEXT,
  lat DECIMAL(10,8) DEFAULT NULL,
  lng DECIMAL(11,8) DEFAULT NULL
) ENGINE=InnoDB;

-- Tabel fasilitas_galeri (banyak gambar per fasilitas)
CREATE TABLE IF NOT EXISTS fasilitas_galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fasilitas_id INT NOT NULL,
  gambar VARCHAR(255) NOT NULL,
  FOREIGN KEY (fasilitas_id) REFERENCES fasilitas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel struktur_desa
CREATE TABLE IF NOT EXISTS struktur_desa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  bio TEXT,
  foto VARCHAR(255)
) ENGINE=InnoDB;

-- Tabel kategori fasilitas pendidikan
CREATE TABLE IF NOT EXISTS fasilitas_pendidikan_kategori (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Tabel fasilitas_pendidikan
CREATE TABLE IF NOT EXISTS fasilitas_pendidikan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori_id INT UNSIGNED DEFAULT NULL,
  deskripsi TEXT,
  foto VARCHAR(255),
  peta TEXT,
  lat DECIMAL(10,8),
  lng DECIMAL(11,8),
  FOREIGN KEY (kategori_id) REFERENCES fasilitas_pendidikan_kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;
-- Jika sudah terlanjur VARCHAR, alter table:
ALTER TABLE fasilitas_pendidikan MODIFY peta TEXT;

-- Tabel kesenian
CREATE TABLE IF NOT EXISTS kesenian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  gambar VARCHAR(255),
  kontak VARCHAR(100),
  lat DECIMAL(10,8) DEFAULT NULL,
  lng DECIMAL(11,8) DEFAULT NULL
) ENGINE=InnoDB;

-- Tabel kesenian_galeri (banyak gambar per kesenian)
CREATE TABLE IF NOT EXISTS kesenian_galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kesenian_id INT NOT NULL,
  gambar VARCHAR(255) NOT NULL,
  FOREIGN KEY (kesenian_id) REFERENCES kesenian(id) ON DELETE CASCADE
) ENGINE=InnoDB; 