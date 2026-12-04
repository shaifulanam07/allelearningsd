const levelData = [
    {
        level: 1,
        title: "Mudah",
        questions: [
            {
                image: "images/planet_mars.png",
                question: "Planet apakah yang dijuluki Planet Merah?",
                options: ["Bumi", "Mars", "Jupiter", "Venus"],
                answer: 1,
                fact: "Mars terlihat merah karena permukaannya banyak mengandung besi oksida (karat)."
            },
            {
                image: "images/rafflesia_arnoldii.png",
                question: "Bunga raksasa asli Indonesia ini bernama?",
                options: ["Bunga Bangkai", "Rafflesia Arnoldii", "Teratai", "Melati"],
                answer: 1,
                fact: "Rafflesia Arnoldii adalah bunga tunggal terbesar di dunia."
            },
            {
                image: "images/candi_borobudur.png",
                question: "Candi Buddha terbesar di dunia yang terletak di Magelang adalah?",
                options: ["Candi Prambanan", "Candi Mendut", "Candi Borobudur", "Candi Sewu"],
                answer: 2,
                fact: "Candi Borobudur dibangun pada abad ke-9 oleh wangsa Syailendra."
            },
            {
                image: "images/komodo_dragon.png",
                question: "Hewan reptil purba endemik Indonesia ini adalah?",
                options: ["Biawak", "Iguana", "Komodo", "Bunglon"],
                answer: 2,
                fact: "Komodo adalah kadal terbesar di dunia yang hanya ada di Indonesia."
            },
            {
                image: "images/angklung.png",
                question: "Alat musik tradisional dari Jawa Barat yang terbuat dari bambu adalah?",
                options: ["Gamelan", "Sasando", "Kolintang", "Angklung"],
                answer: 3,
                fact: "Angklung dimainkan dengan cara digoyangkan dan telah diakui oleh UNESCO."
            }
        ]
    },
    {
        level: 2,
        title: "Sedang",
        questions: [
            {
                image: "images/monas.png",
                question: "Monumen peringatan setinggi 132 meter di Jakarta dinamakan?",
                options: ["Tugu Pahlawan", "Monas", "Tugu Muda", "Patung Dirgantara"],
                answer: 1,
                fact: "Puncak Monas berbentuk lidah api yang dilapisi emas murni."
            },
            {
                image: "images/javan_rhino.png",
                question: "Hewan langka endemik dari Ujung Kulon ini adalah?",
                options: ["Badak Bercula Satu", "Gajah Sumatera", "Harimau", "Tapir"],
                answer: 0,
                fact: "Badak bercula satu adalah salah satu mamalia terlangka di dunia."
            },
            {
                image: "images/fish_gills.png",
                question: "Ikan bernapas di dalam air menggunakan?",
                options: ["Paru-paru", "Kulit", "Insang", "Trakea"],
                answer: 2,
                fact: "Insang menyerap oksigen yang larut di dalam air."
            },
            {
                image: "images/rupiah.png",
                question: "Mata uang resmi negara Indonesia adalah?",
                options: ["Ringgit", "Rupiah", "Dollar", "Baht"],
                answer: 1,
                fact: "Nama Rupiah berasal dari kata India 'rupiya' yang berarti perak."
            },
            {
                image: "images/indonesia_map.png",
                question: "Indonesia disebut negara kepulauan, bahasa lainnya adalah?",
                options: ["Benua", "Archipelago", "Semenanjung", "Daratan"],
                answer: 1,
                fact: "Indonesia memiliki lebih dari 17.000 pulau, menjadikannya negara kepulauan terbesar!"
            }
        ]
    },
    {
        level: 3,
        title: "Sulit",
        questions: [
            {
                image: "images/photosynthesis.png",
                question: "Proses tumbuhan membuat makanannya sendiri disebut?",
                options: ["Metabolisme", "Respirasi", "Fotosintesis", "Pencernaan"],
                answer: 2,
                fact: "Fotosintesis mengubah karbon dioksida dan air menjadi glukosa dengan bantuan cahaya matahari."
            },
            {
                image: "images/saturn.png",
                question: "Planet dalam tata surya yang memiliki cincin paling indah adalah?",
                options: ["Jupiter", "Uranus", "Neptunus", "Saturnus"],
                answer: 3,
                fact: "Cincin Saturnus sebagian besar terdiri dari bongkahan es dan batu."
            },
            {
                image: "images/ki_hajar.png",
                question: "Bapak Pendidikan Nasional Indonesia adalah?",
                options: ["Bung Tomo", "Ki Hajar Dewantara", "Soekarno", "Hatta"],
                answer: 1,
                fact: "Semboyan buatannya yang terkenal adalah 'Tut Wuri Handayani'."
            },
            {
                image: "images/saman_dance.png",
                question: "Tarian tradisional dari Aceh yang dilakukan secara berkelompok adalah?",
                options: ["Tari Saman", "Tari Piring", "Tari Kecak", "Tari Jaipong"],
                answer: 0,
                fact: "Tari Saman sangat cepat dan dimainkan tanpa alat musik, melainkan dengan tepukan tangan."
            },
            {
                image: "images/stomach.png",
                question: "Organ tubuh yang berfungsi meremas dan menghancurkan makanan adalah?",
                options: ["Jantung", "Hati", "Lambung", "Paru-paru"],
                answer: 2,
                fact: "Asam di dalam lambung kita sangat kuat, bahkan bisa melarutkan logam kecil!"
            }
        ]
    },
    {
        level: 4,
        title: "Sangat Sulit",
        questions: [
            {
                image: "https://loremflickr.com/400/300/dna,science/all",
                question: "Molekul yang membawa informasi genetik makhluk hidup disebut?",
                options: ["Sel", "DNA", "Protein", "Vitamin"],
                answer: 1,
                fact: "DNA berbentuk seperti tangga berpilin ganda yang disebut double helix."
            },
            {
                image: "https://loremflickr.com/400/300/eagle,emblem/all",
                question: "Simbol sila ke-3 Pancasila (Persatuan Indonesia) adalah?",
                options: ["Pohon Beringin", "Bintang", "Rantai", "Padi dan Kapas"],
                answer: 0,
                fact: "Pohon beringin melambangkan tempat berteduh dan persatuan seluruh rakyat Indonesia."
            },
            {
                image: "https://loremflickr.com/400/300/shadow,puppet/all",
                question: "Seni pertunjukan tradisional asli Indonesia yang menggunakan bayangan adalah?",
                options: ["Ketoprak", "Ludruk", "Wayang Kulit", "Reog"],
                answer: 2,
                fact: "Wayang Kulit ditetapkan oleh UNESCO sebagai karya agung warisan budaya lisan manusia."
            },
            {
                image: "https://loremflickr.com/400/300/volcano,eruption/all",
                question: "Cairan magma panas yang keluar dari gunung berapi disebut?",
                options: ["Lahar", "Lava", "Abu", "Batu"],
                answer: 1,
                fact: "Lava yang sangat panas suhunya bisa mencapai 1.200 derajat Celcius!"
            },
            {
                image: "https://loremflickr.com/400/300/batik,pattern/all",
                question: "Motif batik khas Cirebon yang bentuknya seperti awan adalah?",
                options: ["Kawung", "Mega Mendung", "Parang", "Truntum"],
                answer: 1,
                fact: "Motif Mega Mendung melambangkan awan pembawa hujan sebagai simbol kesuburan."
            }
        ]
    },
    {
        level: 5,
        title: "Master",
        questions: [
            {
                image: "https://loremflickr.com/400/300/microscope,lab/all",
                question: "Alat untuk melihat benda yang sangat kecil seperti bakteri adalah?",
                options: ["Teleskop", "Periskop", "Mikroskop", "Stetoskop"],
                answer: 2,
                fact: "Mikroskop pertama kali ditemukan pada abad ke-16 dan telah mengubah dunia sains."
            },
            {
                image: "https://loremflickr.com/400/300/traditional,house,padang/all",
                question: "Rumah adat tradisional dari Sumatra Barat yang atapnya melengkung tajam adalah?",
                options: ["Rumah Joglo", "Rumah Gadang", "Rumah Honai", "Rumah Tongkonan"],
                answer: 1,
                fact: "Atap Rumah Gadang yang melengkung tajam terinspirasi dari bentuk tanduk kerbau."
            },
            {
                image: "https://loremflickr.com/400/300/solar,eclipse/all",
                question: "Peristiwa terhalangnya cahaya matahari oleh bulan disebut?",
                options: ["Gerhana Bulan", "Gerhana Matahari", "Bulan Purnama", "Bintang Jatuh"],
                answer: 1,
                fact: "Saat gerhana matahari total, suasana bumi akan menjadi gelap seperti malam hari selama beberapa menit."
            },
            {
                image: "https://loremflickr.com/400/300/abacus,math/all",
                question: "Alat hitung kuno yang menggunakan manik-manik geser adalah?",
                options: ["Sempoa", "Kalkulator", "Busur", "Jangka"],
                answer: 0,
                fact: "Sempoa (Abacus) sudah digunakan di berbagai budaya dunia sejak ribuan tahun lalu sebelum ada kalkulator."
            },
            {
                image: "https://loremflickr.com/400/300/bamboo,monument/all",
                question: "Senjata tradisional yang sering digunakan pahlawan melawan penjajah adalah?",
                options: ["Keris", "Bambu Runcing", "Mandau", "Celurit"],
                answer: 1,
                fact: "Bambu Runcing menjadi simbol keberanian dan perjuangan rakyat Indonesia."
            }
        ]
    }
];

let currentLevelIndex = 0;
let currentQuestionIndex = 0;
let score = 0;
const pointsPerQuestion = 20;

// DOM Elements
const startScreen = document.getElementById('start-screen');
const gameScreen = document.getElementById('game-screen');
const endScreen = document.getElementById('end-screen');

const btnStart = document.getElementById('btn-start');
const btnNext = document.getElementById('btn-next');
const btnNextLevel = document.getElementById('btn-next-level');
const btnRetry = document.getElementById('btn-retry');
const btnRestart = document.getElementById('btn-restart');
const btnAudio = document.getElementById('btn-audio');

const bgm = document.getElementById('bgm');
let isAudioPlaying = false;

const levelIndicator = document.getElementById('level-indicator');
const questionImage = document.getElementById('question-image');
const questionText = document.getElementById('question-text');
const optionsContainer = document.getElementById('options-container');
const scoreDisplay = document.getElementById('score-display');
const progressFill = document.getElementById('progress-fill');

const feedbackOverlay = document.getElementById('feedback-overlay');
const feedbackIcon = document.getElementById('feedback-icon');

const factModal = document.getElementById('fact-modal');
const modalTitle = document.getElementById('modal-title');
const factText = document.getElementById('fact-text');

const endTitle = document.getElementById('end-title');
const endStars = document.getElementById('end-stars');
const finalScore = document.getElementById('final-score');
const endMessage = document.getElementById('end-message');

// Event Listeners
btnStart.addEventListener('click', () => {
    currentLevelIndex = 0;
    startLevel();
});

btnNext.addEventListener('click', () => {
    factModal.classList.add('hidden');
    currentQuestionIndex++;
    if (currentQuestionIndex < levelData[currentLevelIndex].questions.length) {
        loadQuestion();
    } else {
        endLevel();
    }
});

btnNextLevel.addEventListener('click', () => {
    currentLevelIndex++;
    startLevel();
});

btnRetry.addEventListener('click', () => {
    startLevel(); // Restart current level
});

btnRestart.addEventListener('click', () => {
    currentLevelIndex = 0;
    switchScreen(startScreen);
});

btnAudio.addEventListener('click', () => {
    if (isAudioPlaying) {
        bgm.pause();
        btnAudio.innerText = "🔇";
        isAudioPlaying = false;
    } else {
        bgm.play().catch(e => console.log("Audio play failed:", e));
        btnAudio.innerText = "🔊";
        isAudioPlaying = true;
    }
});

// Functions
function switchScreen(screen) {
    startScreen.classList.remove('active');
    gameScreen.classList.remove('active');
    endScreen.classList.remove('active');
    screen.classList.add('active');
}

function startLevel() {
    currentQuestionIndex = 0;
    score = 0;
    scoreDisplay.innerText = score;
    
    // Auto-play audio on first interaction if not playing
    if (!isAudioPlaying && bgm.paused) {
        bgm.play().then(() => {
            isAudioPlaying = true;
            btnAudio.innerText = "🔊";
        }).catch(e => console.log("Auto-play prevented:", e));
    }
    
    const currentLevel = levelData[currentLevelIndex];
    levelIndicator.innerText = `Level ${currentLevel.level}: ${currentLevel.title}`;
    
    switchScreen(gameScreen);
    loadQuestion();
}

function loadQuestion() {
    const q = levelData[currentLevelIndex].questions[currentQuestionIndex];
    questionImage.src = q.image;
    questionText.innerText = q.question;
    
    // Reset options
    optionsContainer.innerHTML = '';
    
    // Update Progress
    const totalQ = levelData[currentLevelIndex].questions.length;
    const progress = (currentQuestionIndex / totalQ) * 100;
    progressFill.style.width = `${progress}%`;

    // Create buttons
    q.options.forEach((option, index) => {
        const btn = document.createElement('button');
        btn.classList.add('option-btn');
        btn.innerText = option;
        btn.addEventListener('click', () => checkAnswer(index, btn));
        optionsContainer.appendChild(btn);
    });
}

function checkAnswer(selectedIndex, btnElement) {
    // Disable all buttons
    const buttons = optionsContainer.querySelectorAll('.option-btn');
    buttons.forEach(b => b.disabled = true);

    const q = levelData[currentLevelIndex].questions[currentQuestionIndex];
    const isCorrect = selectedIndex === q.answer;

    if (isCorrect) {
        btnElement.classList.add('correct');
        score += pointsPerQuestion;
        scoreDisplay.innerText = score;
        showFeedback('✔️', 'correct');
    } else {
        btnElement.classList.add('wrong');
        // Highlight correct answer
        buttons[q.answer].classList.add('correct');
        showFeedback('❌', 'wrong');
    }

    // Show fact modal after a short delay
    setTimeout(() => {
        showFactModal(isCorrect, q.fact);
    }, 1200);
}

function showFeedback(icon, type) {
    feedbackIcon.innerText = icon;
    feedbackOverlay.className = `feedback-overlay ${type}`;
    
    setTimeout(() => {
        feedbackOverlay.classList.add('hidden');
    }, 1000);
}

function showFactModal(isCorrect, fact) {
    if (isCorrect) {
        modalTitle.innerText = "Hebat! Benar Sekali 🌟";
        modalTitle.style.color = "var(--correct-color)";
    } else {
        modalTitle.innerText = "Oops! Kurang Tepat 😅";
        modalTitle.style.color = "var(--wrong-color)";
    }
    factText.innerText = fact;
    factModal.classList.remove('hidden');
}

function endLevel() {
    switchScreen(endScreen);
    progressFill.style.width = '100%';
    finalScore.innerText = score;
    
    // Reset buttons
    btnNextLevel.classList.add('hidden');
    btnRetry.classList.add('hidden');
    btnRestart.classList.add('hidden');
    
    const passingScore = 60; // 3 out of 5 correct
    const isPassed = score >= passingScore;
    const isLastLevel = currentLevelIndex === levelData.length - 1;

    if (isPassed) {
        if (score === 100) {
            endStars.innerText = '🌟🌟🌟';
            endMessage.innerText = "Sempurna! Kamu luar biasa!";
        } else {
            endStars.innerText = '🌟🌟';
            endMessage.innerText = "Bagus! Kamu berhasil lulus level ini.";
        }
        
        if (isLastLevel) {
            endTitle.innerText = "Tamat!";
            endMessage.innerText = "Selamat, kamu telah menyelesaikan semua level!";
            btnRestart.classList.remove('hidden');
        } else {
            endTitle.innerText = `Level ${currentLevelIndex + 1} Selesai!`;
            btnNextLevel.classList.remove('hidden');
        }
    } else {
        endStars.innerText = '🌟';
        endTitle.innerText = "Belum Lulus";
        endMessage.innerText = "Skor kamu belum cukup. Jangan menyerah, ayo coba lagi!";
        btnRetry.classList.remove('hidden');
    }
}
