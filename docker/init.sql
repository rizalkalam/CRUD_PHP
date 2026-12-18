-- Dijalankan otomatis hanya saat volume database masih kosong.
-- Sesuaikan dengan skema asli jika berbeda.
CREATE TABLE IF NOT EXISTS tb_siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  umur INT NOT NULL,
  alamat VARCHAR(255) NOT NULL,
  tgllahir DATE NOT NULL,
  foto VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tb_user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data dummy untuk praktek di kelas (foto memakai gambar placeholder default.svg)
INSERT INTO tb_siswa (nama, umur, alamat, tgllahir, foto) VALUES
('Andi Pratama',   16, 'Jl. Merdeka No. 10, Bandung',      '2010-03-12', 'default.svg'),
('Siti Aisyah',    15, 'Jl. Melati No. 5, Jakarta',        '2011-07-21', 'default.svg'),
('Budi Santoso',   17, 'Jl. Kenanga No. 22, Surabaya',     '2009-01-30', 'default.svg'),
('Dewi Lestari',   16, 'Jl. Mawar No. 8, Yogyakarta',      '2010-09-14', 'default.svg'),
('Rizky Ramadhan', 15, 'Jl. Anggrek No. 3, Semarang',      '2011-05-02', 'default.svg'),
('Putri Handayani',17, 'Jl. Cempaka No. 17, Medan',        '2009-11-25', 'default.svg'),
('Fajar Nugroho',  16, 'Jl. Dahlia No. 9, Malang',         '2010-12-08', 'default.svg'),
('Nadia Safitri',  15, 'Jl. Flamboyan No. 14, Makassar',   '2011-02-19', 'default.svg');
