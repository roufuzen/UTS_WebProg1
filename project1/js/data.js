const dataTouring = [
  {
      "id": 1,
      "title": "Manasan Ban Ceunah",
      "meeting_point": "Gedung Sate, Bandung",
      "destination": "Pangandaran, Jawa Barat",
      "route": "Bandung - Tasikmalaya - Banjar - Pangandaran",
      "event_date": "2027-01-15",
      "price": 100000,
      "description": "Perjalanan touring bersama komunitas Honda Vario 160 untuk meningkatkan solidaritas serta Family Gathering.",
      "image": "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBgLp17fPfE1Cd2QkVhqrZqkzSS1fQk-iaT2_4iGrDZQ&s=10",
      "status": "upcoming"
    },
    {
      "id": 2,
      "title": "Bromo After Ied Al-Fitr",
      "meeting_point": "Banjarnegara, Jawa Tengah",
      "destination": "Taman Nasional Bromo Tengger Semeru, Jawa Timur",
      "route": "Banjarnegara - Telomoyo - Sarangan - Pasuruan",
      "event_date": "2027-03-15",
      "price": 200000,
      "description": "Touring bersama menuju Bromo dan menikmati keindahan alam selama perjalanan.",
      "image": "https://www.remotelands.com/travelogues/app/uploads/2018/01/Bromo_2-1.jpg",
      "status": "upcoming"
    },
    {
      "id": 3,
      "title": "Dieng Plateau Escape",
      "meeting_point": "Alun-alun Purwokerto, Jawa Tengah",
      "destination": "Dataran Tinggi Dieng, Wonosobo",
      "route": "Purwokerto - Banjarnegara - Wonosobo - Dieng",
      "event_date": "2027-04-20",
      "price": 175000,
      "description": "Menjelajahi negeri di atas awan dengan suhu dingin, kawah vulkanik aktif, dan panorama sunrise yang memukau.",
      "image": "https://thumbs.dreamstime.com/b/dieng-landmark-quiet-conditions-june-mount-prau-indonesia-dieng-active-volcano-area-central-java-dieng-281852156.jpg",
      "status": "upcoming"
    },
    {
      "id": 4,
      "title": "Jelajah Kota Tua Jakarta",
      "meeting_point": "Bundaran HI, Jakarta",
      "destination": "Kota Tua, Jakarta Barat",
      "route": "Bundaran HI - Gambir - Glodok - Kota Tua",
      "event_date": "2027-05-10",
      "price": 75000,
      "description": "Napak tilas sejarah sambil mengendarai motor di kawasan heritage Jakarta, mengunjungi museum dan bangunan kolonial ikonik.",
      "image": "https://tse2.mm.bing.net/th/id/OIP.03o85d83fOpbZlAPAGSTZwHaDt?r=0&rs=1&pid=ImgDetMain&o=7&rm=3",
      "status": "upcoming"
    },
    {
      "id": 5,
      "title": "Trans Jawa Matic Challenge",
      "meeting_point": "Alun-alun Bandung, Jawa Barat",
      "destination": "Surabaya, Jawa Timur",
      "route": "Bandung - Cirebon - Semarang - Solo - Surabaya",
      "event_date": "2027-06-01",
      "price": 350000,
      "description": "Tantangan touring lintas Jawa menggunakan motor matic, membuktikan bahwa matic pun bisa menaklukkan Trans Jawa.",
      "image": "https://assets.pikiran-rakyat.com/crop/0x0:0x0/1200x0/webp/photo/2026/03/13/852254899.jpg",
      "status": "upcoming"
    }
];

// Helper: format tanggal "2027-01-15" → "15 JAN 2027"
function formatDate(dateStr) {
  const months = ["JAN","FEB","MAR","APR","MEI","JUN","JUL","AGU","SEP","OKT","NOV","DES"];
  const [y, m, d] = dateStr.split("-");
  return `${d} ${months[parseInt(m) - 1]} ${y}`;
}

// Helper: format harga 100000 → "Rp100.000"
function formatPrice(price) {
  return "Rp" + price.toLocaleString("id-ID");
}
