const fs = require('fs');

const questsText = `const quests = [
  { id: "mango", area: "village", x: 430, y: 1190, icon: "🥭", npc: "Ibu Lani", title: "Carikan aku 5 buah mangga", description: "Ibu Lani membutuhkan 5 mangga untuk pasar Desa Harmoni. Ambil 5 koin mangga yang tersebar di sekitar desa.", type: "collect", target: "mango", amount: 5, rewards: { coins: 30, xp: 40, badge: "Sahabat Desa" } },
  { id: "market", area: "village", x: 690, y: 1210, icon: "🧺", npc: "Bima", title: "Belanja Pasar Pintar", description: "Bantu Bima menghitung total belanja sederhana di pasar desa.", type: "money", rewards: { coins: 35, xp: 45, badge: "Kasir Cilik" } },
  { id: "bridge", area: "mountain", x: 430, y: 280, icon: "🧱", npc: "Pak Wira", title: "Bangun Jembatan Balok", description: "Hitung jumlah balok yang diperlukan agar jembatan Gunung Matematika bisa dilewati.", type: "math", rewards: { gems: 1, xp: 45, badge: "Arsitek Cilik" } },
  { id: "fraction", area: "mountain", x: 645, y: 480, icon: "🍕", npc: "Tara", title: "Bagi Bekal Pendaki", description: "Pilih pecahan yang sesuai supaya bekal dibagi adil.", type: "fraction", rewards: { coins: 30, xp: 45, badge: "Jago Pecahan" } },
  { id: "plant", area: "forest", x: 1760, y: 410, icon: "🌱", npc: "Kak Rimba", title: "Tanam Tanaman Sehat", description: "Bantu tanaman tumbuh dengan memilih kebutuhan fotosintesis yang benar.", type: "science", rewards: { books: 1, xp: 45, badge: "Penjaga Hutan" } },
  { id: "foodchain", area: "forest", x: 1530, y: 595, icon: "☀️", npc: "Maya", title: "Rantai Makanan Hutan", description: "Susun urutan energi pada rantai makanan sederhana.", type: "ecosystem", rewards: { books: 1, coins: 20, xp: 50, badge: "Ahli Ekosistem" } },
  { id: "word", area: "lake", x: 1220, y: 1190, icon: "🔤", npc: "Nara", title: "Susun Kata di Danau Bahasa", description: "Seret huruf ke kotak jawaban untuk membentuk kata Bahasa Indonesia yang benar.", type: "language", rewards: { books: 1, coins: 25, xp: 50, badge: "Ahli Kata" } },
  { id: "sentence", area: "lake", x: 1050, y: 1015, icon: "✍️", npc: "Seno", title: "Rapikan Kalimat", description: "Pilih susunan kalimat yang paling benar dan mudah dipahami.", type: "sentence", rewards: { books: 1, xp: 45, badge: "Penyusun Kalimat" } },
  { id: "science", area: "beach", x: 1990, y: 1180, icon: "🪐", npc: "Dino", title: "Bantu Menemukan Planet", description: "Jawab tantangan sains tentang tata surya di Pantai Sains.", type: "space", rewards: { gems: 1, xp: 50, badge: "Penjelajah Planet" } },
  { id: "water", area: "beach", x: 2155, y: 975, icon: "💧", npc: "Ayu", title: "Siklus Air Pantai", description: "Pilih proses siklus air yang benar berdasarkan petunjuk visual.", type: "watercycle", rewards: { gems: 1, coins: 20, xp: 50, badge: "Sahabat Air" } },
  { id: "culture", area: "city", x: 1230, y: 660, icon: "🎭", npc: "Bu Ratih", title: "Cocokkan Budaya Daerah", description: "Pasangkan budaya daerah dengan wilayah asalnya di Kota Budaya.", type: "culture", rewards: { gems: 2, xp: 55, badge: "Penjaga Budaya" } },
  { id: "mapculture", area: "city", x: 1425, y: 790, icon: "🏠", npc: "Reno", title: "Rumah Adat Nusantara", description: "Kenali rumah adat dan daerah asalnya.", type: "houseculture", rewards: { gems: 1, books: 1, xp: 55, badge: "Arsitek Budaya" } },
  { id: "adaptation", area: "forest", x: 1970, y: 350, icon: "🌵", npc: "Kiki", title: "Adaptasi Makhluk Hidup", description: "Bantu Kiki mengelompokkan adaptasi hewan dan tumbuhan terhadap lingkungannya.", type: "adaptation", rewards: { coins: 30, xp: 50, badge: "Pecinta Ekologi" } },
  { id: "geometry", area: "mountain", x: 655, y: 235, icon: "📐", npc: "Susi", title: "Taman Geometri Susi", description: "Hitung luas dan keliling bangun datar untuk membuat taman bunga.", type: "geometry", rewards: { gems: 1, xp: 50, badge: "Master Geometri" } },
  { id: "energy", area: "beach", x: 2215, y: 1330, icon: "🔌", npc: "Rian", title: "Eksperimen Energi Rian", description: "Bantu Rian mengidentifikasi perubahan bentuk energi di sekitar pantai.", type: "energy", rewards: { coins: 30, xp: 50, badge: "Penyelamat Energi" } },
  { id: "civics", area: "village", x: 260, y: 1035, icon: "🇮🇩", npc: "Pak RT", title: "Musyawarah Warga Desa", description: "Jawab pertanyaan seputar penerapan nilai-nilai Pancasila dalam kehidupan sehari-hari.", type: "civics", rewards: { coins: 40, xp: 45, badge: "Warga Teladan" } },
  { id: "history", area: "city", x: 1070, y: 585, icon: "📜", npc: "Opa Hasan", title: "Museum Kemerdekaan", description: "Jelajahi sejarah perjuangan bangsa Indonesia dan jawab tantangan Opa Hasan.", type: "history", rewards: { gems: 1, books: 1, xp: 50, badge: "Sejarawan Muda" } },
  { id: "proverb", area: "lake", x: 1370, y: 1075, icon: "🗣️", npc: "Dewi", title: "Teka-teki Peribahasa", description: "Uji pemahamanmu tentang peribahasa bahasa Indonesia di tepi danau.", type: "proverb", rewards: { books: 1, xp: 45, badge: "Pujangga Danau" } },
  { id: "scale", area: "mountain", x: 280, y: 410, icon: "🗺️", npc: "Budi", title: "Peta Harta Karun Budi", description: "Hitung jarak sebenarnya menggunakan skala peta yang digambar Budi.", type: "scale", rewards: { coins: 25, xp: 50, badge: "Kartografer Cilik" } },
  { id: "synonym", area: "lake", x: 1390, y: 1295, icon: "📖", npc: "Lia", title: "Padanan Kata Danau", description: "Cari persamaan kata (sinonim) atau lawan kata (antonim) dengan tepat.", type: "synonym", rewards: { books: 1, coins: 20, xp: 45, badge: "Kamus Berjalan" } }
];`;

const miniGamesText = `const miniGames = {
  math: [
    { prompt: "Jembatan punya 4 ruas. Tiap ruas perlu 3 balok. Berapa balok seluruhnya?", answer: "12", options: ["7", "12", "16"], blocks: 12, visual: "🧱🧱🧱 × 4" },
    { prompt: "Sudah ada 8 balok. Jembatan perlu 15 balok. Berapa balok tambahan?", answer: "7", options: ["6", "7", "8"], blocks: 7, visual: "15 - 8 = ?" },
    { prompt: "2 pekerja membawa masing-masing 6 balok. Total baloknya?", answer: "12", options: ["10", "12", "14"], blocks: 12, visual: "👷 6 + 👷 6" }
  ],
  money: [
    { prompt: "Satu mangga Rp2.000. Raka membeli 3 mangga. Total harganya?", answer: "Rp6.000", options: ["Rp5.000", "Rp6.000", "Rp8.000"], visual: "🥭🥭🥭" },
    { prompt: "Sari punya Rp10.000. Ia membeli buku Rp7.000. Sisa uangnya?", answer: "Rp3.000", options: ["Rp2.000", "Rp3.000", "Rp4.000"], visual: "💵 10.000 - 📘 7.000" },
    { prompt: "Bayu membeli 2 pensil, tiap pensil Rp1.500. Total bayar?", answer: "Rp3.000", options: ["Rp2.500", "Rp3.000", "Rp4.000"], visual: "✏️ + ✏️" }
  ],
  fraction: [
    { prompt: "Satu pizza dibagi 4 bagian sama besar. Dua bagian dimakan. Pecahan yang dimakan adalah...", answer: "2/4", options: ["1/4", "2/4", "4/2"], visual: "🍕🍕🍽️🍽️" },
    { prompt: "Dari 8 kue, 4 kue dibagikan. Pecahannya adalah...", answer: "4/8", options: ["4/8", "8/4", "3/8"], visual: "🍪🍪🍪🍪🍽️🍽️🍽️🍽️" },
    { prompt: "Setengah sama artinya dengan...", answer: "1/2", options: ["1/2", "1/3", "2/1"], visual: "🌗" }
  ],
  science: [
    { prompt: "Agar tanaman membuat makanan sendiri, kombinasi yang paling tepat adalah...", answer: "Air, cahaya matahari, dan karbon dioksida", options: ["Air, cahaya matahari, dan karbon dioksida", "Pasir, minyak, dan garam", "Batu, asap, dan es"], visual: "💧 + ☀️ + 🌬️ = 🌱" },
    { prompt: "Bagian tanaman yang paling banyak menangkap cahaya adalah...", answer: "Daun", options: ["Akar", "Daun", "Batang"], visual: "🌿" },
    { prompt: "Jika tanaman kurang air, yang mungkin terjadi adalah...", answer: "Layu", options: ["Layu", "Langsung berbuah", "Berubah menjadi batu"], visual: "🥀" }
  ],
  ecosystem: [
    { prompt: "Urutan rantai makanan yang benar adalah...", answer: "Rumput → belalang → katak", options: ["Rumput → belalang → katak", "Katak → rumput → belalang", "Belalang → katak → rumput"], visual: "🌿 → 🦗 → 🐸" },
    { prompt: "Sumber energi utama bagi tumbuhan adalah...", answer: "Matahari", options: ["Matahari", "Batu", "Bulan"], visual: "☀️" },
    { prompt: "Hewan pemakan tumbuhan disebut...", answer: "Herbivor", options: ["Herbivor", "Karnivor", "Omnivor"], visual: "🦌 + 🌿" }
  ],
  space: [
    { prompt: "Planet ketiga dari Matahari adalah...", answer: "Bumi", options: ["Mars", "Bumi", "Venus"], visual: "☀️ 1 2 🌍" },
    { prompt: "Benda langit yang menjadi pusat tata surya adalah...", answer: "Matahari", options: ["Matahari", "Bulan", "Komet"], visual: "☀️" },
    { prompt: "Planet merah adalah sebutan untuk...", answer: "Mars", options: ["Saturnus", "Mars", "Neptunus"], visual: "🔴 🪐" }
  ],
  watercycle: [
    { prompt: "Air laut menguap karena panas matahari. Proses ini disebut...", answer: "Evaporasi", options: ["Evaporasi", "Erosi", "Rotasi"], visual: "🌊 + ☀️ = ☁️" },
    { prompt: "Awan berubah menjadi hujan. Proses turunnya air disebut...", answer: "Presipitasi", options: ["Presipitasi", "Fotosintesis", "Gravitasi"], visual: "☁️ → 🌧️" },
    { prompt: "Air hujan masuk ke tanah dan menjadi cadangan air. Proses ini disebut...", answer: "Infiltrasi", options: ["Infiltrasi", "Migrasi", "Respirasi"], visual: "🌧️ → 🟫" }
  ],
  language: [
    { prompt: "Susun huruf menjadi kata benda yang ada di sekolah.", word: "BUKU", letters: ["U", "B", "K", "U"] },
    { prompt: "Susun huruf menjadi kata kegiatan yang baik.", word: "BELAJAR", letters: ["A", "B", "R", "E", "J", "L", "A"] },
    { prompt: "Susun huruf menjadi kata tentang alam.", word: "TANAMAN", letters: ["A", "T", "N", "A", "M", "A", "N"] },
    { prompt: "Susun huruf menjadi nama tempat membaca.", word: "PERPUS", letters: ["P", "E", "R", "P", "U", "S"] }
  ],
  sentence: [
    { prompt: "Pilih kalimat yang benar.", answer: "Ibu memasak nasi di dapur.", options: ["Ibu memasak nasi di dapur.", "Dapur nasi memasak ibu.", "Memasak ibu di nasi dapur."], visual: "👩‍🍳 🍚" },
    { prompt: "Pilih kalimat dengan huruf kapital yang benar.", answer: "Raka pergi ke Danau Bahasa.", options: ["raka pergi ke danau bahasa.", "Raka pergi ke Danau Bahasa.", "Raka pergi ke danau bahasa"], visual: "A B C" },
    { prompt: "Pilih kalimat tanya yang benar.", answer: "Di mana buku Sari?", options: ["Di mana buku Sari?", "Di mana buku Sari.", "Buku di mana Sari"], visual: "❓📘" }
  ],
  culture: [
    { prompt: "Pilih pasangan budaya yang benar.", answer: "Tari Saman - Aceh", options: ["Tari Saman - Aceh", "Honai - Bali", "Gamelan - Papua"], visual: "💃 + Aceh" },
    { prompt: "Rumah adat Honai berasal dari...", answer: "Papua", options: ["Papua", "Sumatra Barat", "Kalimantan Selatan"], visual: "🛖" },
    { prompt: "Alat musik angklung berasal dari...", answer: "Jawa Barat", options: ["Jawa Barat", "Maluku", "Nusa Tenggara Timur"], visual: "🎵" }
  ],
  houseculture: [
    { prompt: "Rumah Gadang berasal dari daerah...", answer: "Sumatra Barat", options: ["Sumatra Barat", "Bali", "Sulawesi Utara"], visual: "🏠 Minangkabau" },
    { prompt: "Rumah Tongkonan berasal dari...", answer: "Sulawesi Selatan", options: ["Sulawesi Selatan", "Aceh", "Papua"], visual: "🏘️ Toraja" },
    { prompt: "Rumah Joglo dikenal sebagai rumah adat dari...", answer: "Jawa Tengah", options: ["Jawa Tengah", "Kalimantan Barat", "Maluku"], visual: "🏡 Joglo" }
  ],
  adaptation: [
    { prompt: "Kaktus memiliki daun berbentuk duri. Apa tujuan utama adaptasi ini?", answer: "Mengurangi penguapan air", options: ["Mengurangi penguapan air", "Menangkap serangga", "Mempercepat fotosintesis"], visual: "🌵" },
    { prompt: "Bunglon mengubah warna kulitnya sesuai tempat ia berada. Kemampuan ini disebut...", answer: "Mimikri", options: ["Mimikri", "Kamuflase", "Autotomi"], visual: "🦎" }
  ],
  geometry: [
    { prompt: "Sebuah taman berbentuk persegi dengan panjang sisi 6 meter. Berapa luas taman tersebut?", answer: "36 m²", options: ["24 m²", "36 m²", "12 m²"], shape: "square", size: 6, visual: "📏 Sisi = 6m" },
    { prompt: "Kolam ikan berbentuk persegi panjang dengan panjang 8m dan lebar 5m. Keliling kolam adalah...", answer: "26 m", options: ["13 m", "40 m", "26 m"], shape: "rectangle", width: 8, height: 5, visual: "📏 8m × 5m" }
  ],
  energy: [
    { prompt: "Saat kita menyalakan kipas angin, terjadi perubahan energi...", answer: "Listrik menjadi gerak", options: ["Listrik menjadi gerak", "Gerak menjadi panas", "Listrik menjadi suara"], visual: "🔌 ➡️ 🌀" },
    { prompt: "Panel surya dipasang untuk menangkap sinar matahari. Energi cahaya diubah menjadi energi...", answer: "Listrik", options: ["Listrik", "Kimia", "Gerak"], visual: "☀️ ➡️ 🔋" }
  ],
  civics: [
    { prompt: "Kegiatan 'Gotong Royong' membersihkan selokan desa merupakan pengamalan Pancasila sila ke...", answer: "3", options: ["2", "3", "5"], visual: "🤝 Gotong Royong" },
    { prompt: "Menghormati teman yang sedang beribadah sesuai agamanya adalah wujud penerapan sila...", answer: "Pertama", options: ["Pertama", "Kedua", "Ketiga"], visual: "🕌 ⛪ 🕍" }
  ],
  history: [
    { prompt: "Siapakah tokoh yang membacakan teks Proklamasi Kemerdekaan Indonesia?", answer: "Ir. Soekarno", options: ["Ir. Soekarno", "Drs. Moh. Hatta", "Sayuti Melik"], visual: "🎤 17 Agustus 1945" },
    { prompt: "Di kota manakah teks proklamasi kemerdekaan Indonesia dibacakan?", answer: "Jakarta", options: ["Jakarta", "Bandung", "Surabaya"], visual: "📍 Jl. Pegangsaan Timur" }
  ],
  proverb: [
    { prompt: "Apa arti dari peribahasa 'Tong kosong nyaring bunyinya'?", answer: "Orang yang bodoh biasanya banyak bicara", options: ["Orang yang bodoh biasanya banyak bicara", "Orang pintar suka mengalah", "Tempat kosong bunyinya keras"], visual: "🛢️ 🗣️" },
    { prompt: "Lengkapilah peribahasa ini: 'Ada udang di balik...'", answer: "batu", options: ["daun", "batu", "air"], visual: "🦐 ➡️ ❓" }
  ],
  scale: [
    { prompt: "Skala peta 1 : 100.000. Jarak pada peta 3 cm. Berapa jarak sebenarnya?", answer: "3 km", options: ["300 m", "3 km", "30 km"], visual: "🗺️ 1:100.000" },
    { prompt: "Skala peta adalah 1 : 50. Jarak sebenarnya 10 meter. Jarak pada peta adalah...", answer: "20 cm", options: ["2 cm", "10 cm", "20 cm"], visual: "🗺️ Jarak Sebenarnya = 10m" }
  ],
  synonym: [
    { prompt: "Persamaan kata (sinonim) dari kata 'Bahagia' adalah...", answer: "Gembira", options: ["Gembira", "Sedih", "Duka"], visual: "😊 = ?" },
    { prompt: "Lawan kata (antonim) dari kata 'Rajin' adalah...", answer: "Malas", options: ["Pintar", "Malas", "Sombong"], visual: "📚 ✖️ 💤" }
  ]
};`;

let content = fs.readFileSync('script.js', 'utf8');

// replace quests
content = content.replace(/const quests = \[[\s\S]*?\n\];/, questsText);

// replace miniGames
content = content.replace(/const miniGames = \{[\s\S]*?\n\};/, miniGamesText);

// replace player class name (avatar emojis)
// .replace(/player avatar-\$\{state\.character\}/g) -> that part doesn't have emojis.
// Wait, the character class was player avatar-raka, so no emojis there.

fs.writeFileSync('script.js', content, 'utf8');
console.log('Fixed script.js!');
