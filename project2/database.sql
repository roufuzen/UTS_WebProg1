CREATE DATABASE IF NOT EXISTS rideventure CHARACTER SET utf8mb4;
USE rideventure;

DROP TABLE IF EXISTS touring;
CREATE TABLE touring (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  meeting_point VARCHAR(150) NOT NULL,
  destination VARCHAR(200) NOT NULL,
  route VARCHAR(255) NOT NULL,
  event_date DATE NOT NULL,
  price INT NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(500) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'upcoming'
);

INSERT INTO touring (title, meeting_point, destination, route, event_date, price, description, image, status) VALUES
('Manasan Ban Ceunah','Gedung Sate, Bandung','Pangandaran, Jawa Barat','Bandung - Tasikmalaya - Banjar - Pangandaran','2027-01-15',100000,'Perjalanan touring bersama komunitas Honda Vario 160 untuk meningkatkan solidaritas serta Family Gathering.','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBgLp17fPfE1Cd2QkVhqrZqkzSS1fQk-iaT2_4iGrDZQ&s=10','upcoming'),
('Bromo After Ied Al-Fitr','Banjarnegara, Jawa Tengah','Taman Nasional Bromo Tengger Semeru, Jawa Timur','Banjarnegara - Telomoyo - Sarangan - Pasuruan','2027-03-15',200000,'Touring bersama menuju Bromo dan menikmati keindahan alam selama perjalanan.','https://www.remotelands.com/travelogues/app/uploads/2018/01/Bromo_2-1.jpg','upcoming'),
('Dieng Plateau Escape','Alun-alun Purwokerto, Jawa Tengah','Dataran Tinggi Dieng, Wonosobo','Purwokerto - Banjarnegara - Wonosobo - Dieng','2027-04-20',175000,'Menjelajahi negeri di atas awan dengan suhu dingin, kawah vulkanik aktif, dan panorama sunrise yang memukau.','https://thumbs.dreamstime.com/b/dieng-landmark-quiet-conditions-june-mount-prau-indonesia-dieng-active-volcano-area-central-java-dieng-281852156.jpg','upcoming'),
('Jelajah Kota Tua Jakarta','Bundaran HI, Jakarta','Kota Tua, Jakarta Barat','Bundaran HI - Gambir - Glodok - Kota Tua','2027-05-10',75000,'Napak tilas sejarah sambil mengendarai motor di kawasan heritage Jakarta, mengunjungi museum dan bangunan kolonial ikonik.','https://tse2.mm.bing.net/th/id/OIP.03o85d83fOpbZlAPAGSTZwHaDt?r=0&rs=1&pid=ImgDetMain&o=7&rm=3','upcoming'),
('Trans Jawa Matic Challenge','Alun-alun Bandung, Jawa Barat','Surabaya, Jawa Timur','Bandung - Cirebon - Semarang - Solo - Surabaya','2027-06-01',350000,'Tantangan touring lintas Jawa menggunakan motor matic, membuktikan bahwa matic pun bisa menaklukkan Trans Jawa.','https://assets.pikiran-rakyat.com/crop/0x0:0x0/1200x0/webp/photo/2026/03/13/852254899.jpg','upcoming');
