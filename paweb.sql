DROP TABLE IF EXISTS nota;
DROP TABLE IF EXISTS minuman;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
  id INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  username VARCHAR(100) NOT NULL,
  pass VARCHAR(255) NOT NULL,
  alamat VARCHAR(255) NOT NULL,
  hak ENUM('user','admin') NOT NULL DEFAULT 'user',
  PRIMARY KEY (id),
  UNIQUE KEY unique_username (username),
  UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu (
  id INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  foto VARCHAR(255) NOT NULL,
  deskripsi TEXT NOT NULL,
  jenis VARCHAR(100) NOT NULL DEFAULT 'Western',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE minuman (
  id INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  foto VARCHAR(255) NOT NULL,
  deskripsi TEXT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE nota (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  nama_pelanggan VARCHAR(100) NOT NULL,
  tanggal DATE NOT NULL,
  total INT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_nota_user_id (user_id),
  CONSTRAINT fk_nota_user
    FOREIGN KEY (user_id) REFERENCES user(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO user (nama, email, username, pass, alamat, hak) VALUES
('Admin', 'admin@gmail.com', 'admin', '$2y$10$2tJfEtbAl44XqNSdlAsfl.aCj/TLENVF95Qn.F2SkDjM2qyH4IfOm', 'Admin', 'admin');

INSERT INTO menu (id, nama, harga, foto, deskripsi, jenis) VALUES
(48, 'Rendang', 125000, 'rendang1.jpg', 'Rendang makanan khas Indonesia', 'Indonesia'),
(49, 'Sushi', 20000, 'sushi0.jpg', 'Sushi khas Jepang', 'Japanese'),
(50, 'Rawon', 12000, 'rawon.jpg', 'Rawon khas Indonesia', 'Indonesia'),
(52, 'Hot Dog', 35000, 'Hot-Dogs.jpg', 'Hot dog Western', 'Western'),
(53, 'Hamburger', 40000, 'hamburger.jpg', 'Hamburger Western', 'Western'),
(54, 'Ramen', 20000, 'ramen1.jpg', 'Ramen khas Jepang', 'Japanese'),
(55, 'Steak', 50000, 'steak.jpg', 'Steak daging sapi', 'Western');

INSERT INTO minuman (id, nama, harga, foto, deskripsi) VALUES
(1, 'Es Jeruk', 8000, 'es-jeruk.jpg', 'Es jeruk minuman yang menyegarkan'),
(2, 'Milkshake Strawberry', 30000, 'milkshake.jpg', 'Milkshake susu dengan rasa strawberry'),
(3, 'Jus Alpukat', 25000, 'juice-alpukat.jpg', 'Jus alpukat yang segar'),
(4, 'Oreo Frappe', 20000, 'OREO_FRAPPE.jpg', 'Minuman frappe dengan campuran Oreo');

ALTER TABLE menu AUTO_INCREMENT = 56;
ALTER TABLE minuman AUTO_INCREMENT = 5;
ALTER TABLE user AUTO_INCREMENT = 2;
ALTER TABLE nota AUTO_INCREMENT = 1;