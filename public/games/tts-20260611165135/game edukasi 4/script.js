const levels = [
  {
    title: "Level 1 - Kosakata Sekolah",
    words: [
      { number: 1, answer: "BUKU", clue: "Benda untuk membaca dan belajar", row: 0, col: 3, direction: "down" },
      { number: 2, answer: "BEL", clue: "Benda yang berbunyi tanda masuk atau pulang", row: 0, col: 5, direction: "down" },
      { number: 3, answer: "SEKOLAH", clue: "Tempat siswa belajar", row: 1, col: 9, direction: "down" },
      { number: 4, answer: "KELAS", clue: "Ruangan tempat belajar", row: 2, col: 3, direction: "across" },
      { number: 5, answer: "SISWA", clue: "Anak yang belajar di sekolah", row: 2, col: 7, direction: "down" },
      { number: 6, answer: "GURU", clue: "Orang yang mengajar di kelas", row: 3, col: 0, direction: "across" },
      { number: 7, answer: "TAS", clue: "Tempat membawa buku dan alat tulis", row: 4, col: 5, direction: "across" },
      { number: 8, answer: "PAPAN", clue: "Alat tulis besar di depan kelas", row: 6, col: 6, direction: "across" },
      { number: 9, answer: "PENA", clue: "Alat untuk menulis dengan tinta", row: 6, col: 6, direction: "down" },
      { number: 10, answer: "MEJA", clue: "Tempat untuk menulis atau meletakkan buku", row: 9, col: 3, direction: "across" }
    ]
  },
  {
    title: "Level 2 - Hewan",
    words: [
      { number: 1, answer: "SAPI", clue: "Hewan yang menghasilkan susu", row: 0, col: 9, direction: "down" },
      { number: 2, answer: "AYAM", clue: "Hewan berkaki dua yang berkokok", row: 1, col: 7, direction: "across" },
      { number: 3, answer: "BURUNG", clue: "Hewan yang dapat terbang", row: 3, col: 4, direction: "down" },
      { number: 4, answer: "KUCING", clue: "Hewan yang suka mengeong", row: 3, col: 6, direction: "across" },
      { number: 5, answer: "KAMBING", clue: "Hewan bertanduk yang suka makan rumput", row: 3, col: 6, direction: "down" },
      { number: 6, answer: "GAJAH", clue: "Hewan besar yang memiliki belalai", row: 3, col: 11, direction: "down" },
      { number: 7, answer: "KUDA", clue: "Hewan yang sering ditunggangi", row: 4, col: 3, direction: "across" },
      { number: 8, answer: "BEBEK", clue: "Hewan yang suka berenang", row: 6, col: 1, direction: "down" },
      { number: 9, answer: "KELINCI", clue: "Hewan bertelinga panjang", row: 7, col: 0, direction: "across" },
      { number: 10, answer: "IKAN", clue: "Hewan yang hidup di air", row: 10, col: 0, direction: "across" }
    ]
  },
  {
    title: "Level 3 - Buah",
    words: [
      { number: 1, answer: "PEPAYA", clue: "Buah berwarna jingga dan banyak biji", row: 0, col: 5, direction: "across" },
      { number: 2, answer: "PISANG", clue: "Buah kuning yang disukai monyet", row: 0, col: 5, direction: "down" },
      { number: 3, answer: "APEL", clue: "Buah berwarna merah atau hijau", row: 0, col: 8, direction: "down" },
      { number: 4, answer: "DURIAN", clue: "Buah berduri dan berbau kuat", row: 1, col: 3, direction: "down" },
      { number: 5, answer: "MELON", clue: "Buah bulat berdaging hijau", row: 4, col: 1, direction: "down" },
      { number: 6, answer: "MANGGA", clue: "Buah manis yang sering berwarna kuning", row: 4, col: 7, direction: "down" },
      { number: 7, answer: "JERUK", clue: "Buah yang rasanya manis atau asam", row: 4, col: 9, direction: "down" },
      { number: 8, answer: "SEMANGKA", clue: "Buah besar berair dan berwarna merah", row: 5, col: 0, direction: "across" },
      { number: 9, answer: "ANGGUR", clue: "Buah kecil yang bergerombol", row: 7, col: 5, direction: "across" },
      { number: 10, answer: "NANAS", clue: "Buah berduri dengan mahkota daun", row: 9, col: 4, direction: "across" }
    ]
  },
  {
    title: "Level 4 - Anggota Tubuh",
    words: [
      { number: 1, answer: "MATA", clue: "Indra untuk melihat", row: 0, col: 7, direction: "across" },
      { number: 2, answer: "MULUT", clue: "Bagian tubuh untuk makan dan berbicara", row: 0, col: 7, direction: "down" },
      { number: 3, answer: "RAMBUT", clue: "Bagian yang tumbuh di kepala", row: 1, col: 11, direction: "down" },
      { number: 4, answer: "KAKI", clue: "Bagian tubuh untuk berjalan", row: 2, col: 3, direction: "down" },
      { number: 5, answer: "TELINGA", clue: "Indra untuk mendengar", row: 2, col: 5, direction: "across" },
      { number: 6, answer: "TANGAN", clue: "Bagian tubuh untuk memegang", row: 2, col: 5, direction: "down" },
      { number: 7, answer: "KEPALA", clue: "Bagian tubuh tempat otak", row: 3, col: 0, direction: "across" },
      { number: 8, answer: "GIGI", clue: "Bagian tubuh untuk mengunyah makanan", row: 6, col: 2, direction: "down" },
      { number: 9, answer: "PERUT", clue: "Bagian tubuh tempat makanan dicerna", row: 6, col: 7, direction: "across" },
      { number: 10, answer: "HIDUNG", clue: "Indra untuk mencium bau", row: 7, col: 1, direction: "across" }
    ]
  },
  {
    title: "Level 5 - Benda di Rumah",
    words: [
      { number: 1, answer: "PINTU", clue: "Tempat keluar masuk rumah", row: 0, col: 9, direction: "down" },
      { number: 2, answer: "KURSI", clue: "Tempat duduk", row: 1, col: 5, direction: "across" },
      { number: 3, answer: "KASUR", clue: "Tempat untuk tidur", row: 1, col: 5, direction: "down" },
      { number: 4, answer: "LAMPU", clue: "Benda yang menerangi ruangan", row: 2, col: 3, direction: "down" },
      { number: 5, answer: "JENDELA", clue: "Tempat cahaya dan udara masuk", row: 3, col: 7, direction: "down" },
      { number: 6, answer: "JAM", clue: "Benda penunjuk waktu", row: 5, col: 1, direction: "down" },
      { number: 7, answer: "PIRING", clue: "Tempat menaruh makanan", row: 5, col: 3, direction: "across" },
      { number: 8, answer: "SAPU", clue: "Alat untuk membersihkan lantai", row: 6, col: 0, direction: "across" },
      { number: 9, answer: "SENDOK", clue: "Alat untuk makan", row: 7, col: 6, direction: "across" },
      { number: 10, answer: "LEMARI", clue: "Tempat menyimpan pakaian", row: 9, col: 4, direction: "across" }
    ]
  },
  {
    title: "Level 6 - Alam",
    words: [
      { number: 1, answer: "POHON", clue: "Tumbuhan besar berbatang", row: 0, col: 0, direction: "down" },
      { number: 2, answer: "LANGIT", clue: "Tempat awan terlihat", row: 1, col: 3, direction: "down" },
      { number: 3, answer: "BUNGA", clue: "Tumbuhan indah dan berwarna", row: 1, col: 8, direction: "down" },
      { number: 4, answer: "HUJAN", clue: "Air yang turun dari langit", row: 2, col: 0, direction: "across" },
      { number: 5, answer: "SUNGAI", clue: "Aliran air di daratan", row: 3, col: 6, direction: "down" },
      { number: 6, answer: "GUNUNG", clue: "Tempat tinggi yang menjulang", row: 4, col: 3, direction: "across" },
      { number: 7, answer: "LAUT", clue: "Kumpulan air asin yang luas", row: 6, col: 0, direction: "across" },
      { number: 8, answer: "AIR", clue: "Benda cair yang kita minum", row: 6, col: 1, direction: "down" },
      { number: 9, answer: "TANAH", clue: "Tempat tanaman tumbuh", row: 7, col: 5, direction: "across" },
      { number: 10, answer: "AWAN", clue: "Gumpalan putih di langit", row: 7, col: 8, direction: "down" }
    ]
  },
  {
    title: "Level 7 - Profesi",
    words: [
      { number: 1, answer: "NELAYAN", clue: "Orang yang menangkap ikan di laut", row: 0, col: 8, direction: "down" },
      { number: 2, answer: "TENTARA", clue: "Orang yang menjaga keamanan negara", row: 0, col: 11, direction: "down" },
      { number: 3, answer: "PETANI", clue: "Orang yang menanam padi di sawah", row: 2, col: 6, direction: "down" },
      { number: 4, answer: "PERAWAT", clue: "Orang yang membantu merawat pasien", row: 3, col: 5, direction: "across" },
      { number: 5, answer: "DOKTER", clue: "Orang yang mengobati pasien", row: 6, col: 2, direction: "down" },
      { number: 6, answer: "POLISI", clue: "Orang yang menjaga keamanan dan lalu lintas", row: 7, col: 1, direction: "across" },
      { number: 7, answer: "SOPIR", clue: "Orang yang mengemudikan kendaraan", row: 7, col: 5, direction: "down" },
      { number: 8, answer: "KOKI", clue: "Orang yang memasak makanan", row: 8, col: 8, direction: "down" },
      { number: 9, answer: "PILOT", clue: "Orang yang menerbangkan pesawat", row: 9, col: 5, direction: "across" },
      { number: 10, answer: "GURU", clue: "Orang yang mengajar di sekolah", row: 11, col: 0, direction: "across" }
    ]
  },
  {
    title: "Level 8 - Transportasi",
    words: [
      { number: 1, answer: "MOTOR", clue: "Kendaraan roda dua bermesin", row: 0, col: 3, direction: "across" },
      { number: 2, answer: "MOBIL", clue: "Kendaraan roda empat", row: 0, col: 3, direction: "down" },
      { number: 3, answer: "BECAK", clue: "Kendaraan roda tiga yang dikayuh", row: 2, col: 3, direction: "across" },
      { number: 4, answer: "KAPAL", clue: "Kendaraan yang berjalan di air", row: 2, col: 7, direction: "down" },
      { number: 5, answer: "TRUK", clue: "Kendaraan besar untuk membawa barang", row: 4, col: 0, direction: "down" },
      { number: 6, answer: "PESAWAT", clue: "Kendaraan yang terbang di udara", row: 4, col: 5, direction: "down" },
      { number: 7, answer: "BUS", clue: "Kendaraan umum untuk banyak penumpang", row: 4, col: 9, direction: "down" },
      { number: 8, answer: "PERAHU", clue: "Kendaraan kecil di air", row: 5, col: 4, direction: "across" },
      { number: 9, answer: "KERETA", clue: "Kendaraan yang berjalan di rel", row: 7, col: 0, direction: "across" },
      { number: 10, answer: "SEPEDA", clue: "Kendaraan roda dua yang dikayuh", row: 9, col: 0, direction: "across" }
    ]
  },
  {
    title: "Level 9 - PPKn Sikap Baik",
    words: [
      { number: 1, answer: "JUJUR", clue: "Berkata sesuai kenyataan", row: 0, col: 1, direction: "down" },
      { number: 2, answer: "PEDULI", clue: "Mau memperhatikan dan membantu orang lain", row: 0, col: 3, direction: "down" },
      { number: 3, answer: "DAMAI", clue: "Hidup tenang tanpa bertengkar", row: 0, col: 11, direction: "down" },
      { number: 4, answer: "TOLONG", clue: "Membantu orang yang membutuhkan", row: 1, col: 9, direction: "down" },
      { number: 5, answer: "HORMAT", clue: "Menghargai orang tua, guru, dan teman", row: 2, col: 8, direction: "across" },
      { number: 6, answer: "TERTIB", clue: "Mematuhi aturan dengan baik", row: 2, col: 13, direction: "down" },
      { number: 7, answer: "RUKUN", clue: "Hidup baik dan tidak bertengkar", row: 3, col: 0, direction: "across" },
      { number: 8, answer: "SOPAN", clue: "Bersikap baik dalam berbicara dan bertindak", row: 3, col: 6, direction: "down" },
      { number: 9, answer: "DISIPLIN", clue: "Taat pada aturan dan waktu", row: 5, col: 2, direction: "across" },
      { number: 10, answer: "RAJIN", clue: "Suka belajar dan bekerja sungguh-sungguh", row: 7, col: 2, direction: "across" }
    ]
  },
  {
    title: "Level 10 - Pengetahuan Umum SD",
    words: [
      { number: 1, answer: "TEMAN", clue: "Orang yang bermain dan belajar bersama", row: 0, col: 2, direction: "across" },
      { number: 2, answer: "MERAH", clue: "Warna pada bendera Indonesia", row: 0, col: 4, direction: "down" },
      { number: 3, answer: "PANCASILA", clue: "Dasar negara Indonesia", row: 1, col: 8, direction: "down" },
      { number: 4, answer: "PRESTASI", clue: "Hasil baik karena usaha", row: 2, col: 3, direction: "across" },
      { number: 5, answer: "GARUDA", clue: "Lambang negara Indonesia", row: 3, col: 11, direction: "down" },
      { number: 6, answer: "PUTIH", clue: "Warna bendera Indonesia selain merah", row: 4, col: 0, direction: "across" },
      { number: 7, answer: "BELAJAR", clue: "Kegiatan untuk menambah ilmu", row: 5, col: 5, direction: "across" },
      { number: 8, answer: "BENDERA", clue: "Kain lambang negara", row: 5, col: 5, direction: "down" },
      { number: 9, answer: "INDONESIA", clue: "Nama negara kita", row: 9, col: 0, direction: "across" },
      { number: 10, answer: "SEKOLAH", clue: "Tempat siswa belajar", row: 11, col: 0, direction: "across" }
    ]
  }
];

const POINTS_PER_WORD = 10;
const MAX_LEVEL_SCORE = 100;
const KEYBOARD_LETTERS = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");

const gridElement = document.getElementById("crosswordGrid");
const acrossCluesElement = document.getElementById("acrossClues");
const downCluesElement = document.getElementById("downClues");
const correctCountElement = document.getElementById("correctCount");
const totalWordsElement = document.getElementById("totalWords");
const levelIndicatorElement = document.getElementById("levelIndicator");
const levelTitleElement = document.getElementById("levelTitle");
const levelScoreElement = document.getElementById("levelScore");
const totalScoreElement = document.getElementById("totalScore");
const messageTextElement = document.getElementById("messageText");
const finalResultElement = document.getElementById("finalResult");
const finalScoreTextElement = document.getElementById("finalScoreText");
const gameAreaElement = document.getElementById("gameArea");
const controlButtonsElement = document.getElementById("controlButtons");
const virtualKeyboardSection = document.getElementById("virtualKeyboardSection");
const letterKeyboardElement = document.getElementById("letterKeyboard");
const checkButton = document.getElementById("checkButton");
const resetButton = document.getElementById("resetButton");
const hintButton = document.getElementById("hintButton");
const playAgainButton = document.getElementById("playAgainButton");
const nextLevelButton = document.getElementById("nextLevelButton");
const restartFinalButton = document.getElementById("restartFinalButton");
const deleteKeyButton = document.getElementById("deleteKeyButton");
const clearCellButton = document.getElementById("clearCellButton");

let currentLevelIndex = 0;
let currentWords = [];
let puzzleCells = new Map();
let rowCount = 0;
let colCount = 0;
let activeWordNumber = 1;
let activeDirection = "across";
let activeInputKey = "";
let currentLevelScore = 0;
let levelCompleted = false;
let levelScores = Array(levels.length).fill(0);

document.addEventListener("DOMContentLoaded", initGame);

function initGame() {
  renderVirtualKeyboard();
  bindButtons();
  restartGame();
}

function bindButtons() {
  checkButton.addEventListener("click", checkAnswers);
  resetButton.addEventListener("click", resetLevel);
  hintButton.addEventListener("click", giveHint);
  playAgainButton.addEventListener("click", restartGame);
  nextLevelButton.addEventListener("click", nextLevel);
  restartFinalButton.addEventListener("click", restartGame);
  deleteKeyButton.addEventListener("click", deleteActiveLetter);
  clearCellButton.addEventListener("click", clearActiveCell);
}

function renderVirtualKeyboard() {
  letterKeyboardElement.innerHTML = "";

  KEYBOARD_LETTERS.forEach((letter) => {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "key-button";
    button.textContent = letter;
    button.setAttribute("aria-label", `Huruf ${letter}`);
    button.addEventListener("click", () => fillActiveLetter(letter));
    letterKeyboardElement.appendChild(button);
  });
}

function loadLevel(index) {
  currentLevelIndex = index;
  currentWords = levels[currentLevelIndex].words;
  currentLevelScore = 0;
  levelCompleted = false;
  activeWordNumber = currentWords[0].number;
  activeDirection = currentWords[0].direction;

  finalResultElement.classList.add("hidden");
  gameAreaElement.classList.remove("hidden");
  controlButtonsElement.classList.remove("hidden");
  virtualKeyboardSection.classList.remove("hidden");
  nextLevelButton.classList.add("hidden");
  checkButton.disabled = false;
  resetButton.disabled = false;
  hintButton.disabled = false;
  setVirtualKeyboardDisabled(false);

  levelIndicatorElement.textContent = `Level ${currentLevelIndex + 1} dari ${levels.length}`;
  levelTitleElement.textContent = levels[currentLevelIndex].title;
  totalWordsElement.textContent = currentWords.length;

  buildPuzzleData();
  buildGrid();
  renderClues();
  updateScore(0, `Level ${currentLevelIndex + 1} dimulai. Baca petunjuknya dan isi kotak putih.`);
  selectInitialCell();
}

function buildPuzzleData() {
  puzzleCells = new Map();
  rowCount = 0;
  colCount = 0;

  currentWords.forEach((word) => {
    const wordLength = word.answer.length;
    rowCount = Math.max(rowCount, word.row + (word.direction === "down" ? wordLength : 1));
    colCount = Math.max(colCount, word.col + (word.direction === "across" ? wordLength : 1));

    getWordCells(word).forEach((cell, index) => {
      const key = getCellKey(cell.row, cell.col);
      const letter = word.answer[index];
      const existingCell = puzzleCells.get(key);

      if (existingCell && existingCell.letter !== letter) {
        throw new Error(`Bentrok huruf di baris ${cell.row}, kolom ${cell.col}`);
      }

      const cellData = existingCell || {
        row: cell.row,
        col: cell.col,
        letter,
        starts: [],
        words: []
      };

      if (index === 0) {
        cellData.starts.push(word.number);
      }

      cellData.words.push({
        number: word.number,
        direction: word.direction,
        index
      });

      puzzleCells.set(key, cellData);
    });
  });
}

function buildGrid() {
  gridElement.innerHTML = "";
  gridElement.style.setProperty("--cols", colCount);

  for (let row = 0; row < rowCount; row += 1) {
    for (let col = 0; col < colCount; col += 1) {
      const key = getCellKey(row, col);
      const cellData = puzzleCells.get(key);
      const cellElement = document.createElement("div");
      cellElement.className = "cell";

      if (!cellData) {
        cellElement.classList.add("blocked");
        cellElement.setAttribute("aria-hidden", "true");
        gridElement.appendChild(cellElement);
        continue;
      }

      cellElement.classList.add("playable");
      cellElement.dataset.key = key;

      if (cellData.starts.length > 0) {
        const numberElement = document.createElement("span");
        numberElement.className = "cell-number";
        numberElement.textContent = cellData.starts.join("/");
        cellElement.appendChild(numberElement);
      }

      const inputElement = document.createElement("input");
      inputElement.type = "text";
      inputElement.maxLength = 1;
      inputElement.inputMode = "none";
      inputElement.autocomplete = "off";
      inputElement.spellcheck = false;
      inputElement.readOnly = true;
      inputElement.dataset.key = key;
      inputElement.dataset.row = row;
      inputElement.dataset.col = col;
      inputElement.setAttribute("aria-label", `Baris ${row + 1}, kolom ${col + 1}`);
      inputElement.setAttribute("aria-readonly", "true");

      inputElement.addEventListener("focus", handleCellFocus);
      inputElement.addEventListener("input", handleCellInput);
      inputElement.addEventListener("keydown", handleCellKeydown);
      inputElement.addEventListener("click", handleCellFocus);

      cellElement.appendChild(inputElement);
      gridElement.appendChild(cellElement);
    }
  }
}

function renderClues() {
  acrossCluesElement.innerHTML = "";
  downCluesElement.innerHTML = "";

  currentWords.forEach((word) => {
    const clueItem = document.createElement("li");
    const clueButton = document.createElement("button");
    const numberElement = document.createElement("span");
    const clueTextElement = document.createElement("span");

    clueButton.type = "button";
    clueButton.className = "clue-button";
    clueButton.dataset.wordNumber = String(word.number);
    clueButton.addEventListener("click", () => selectWord(word.number));

    numberElement.className = "clue-number";
    numberElement.textContent = word.number;
    clueTextElement.textContent = word.clue;

    clueButton.append(numberElement, clueTextElement);
    clueItem.appendChild(clueButton);

    if (word.direction === "across") {
      acrossCluesElement.appendChild(clueItem);
    } else {
      downCluesElement.appendChild(clueItem);
    }
  });
}

function checkAnswers() {
  clearCheckFeedback();
  removeHintMarks();

  let correctWords = 0;

  currentWords.forEach((word) => {
    const answer = getTypedWord(word);
    const clueButton = getClueButton(word.number);

    if (answer === word.answer) {
      correctWords += 1;
      clueButton.classList.add("clue-correct");
      getWordCells(word).forEach((cell) => {
        getCellElement(cell.row, cell.col).classList.add("correct");
      });
      return;
    }

    clueButton.classList.add("clue-wrong");
    getWordCells(word).forEach((cell, index) => {
      const inputElement = getInputElement(cell.row, cell.col);
      const cellElement = getCellElement(cell.row, cell.col);

      if (inputElement.value === word.answer[index]) {
        cellElement.classList.add("correct");
      } else {
        cellElement.classList.add("wrong");
      }
    });
  });

  currentLevelScore = correctWords * POINTS_PER_WORD;

  if (correctWords === currentWords.length) {
    finishLevel(correctWords);
    return;
  }

  if (correctWords === 0) {
    updateScore(correctWords, "Yuk coba lagi. Baca petunjuknya pelan-pelan.");
  } else if (correctWords < Math.ceil(currentWords.length / 2)) {
    updateScore(correctWords, "Bagus, sudah ada yang benar. Lanjutkan!");
  } else {
    updateScore(correctWords, "Hebat, kamu sudah dekat! Periksa kotak merah muda.");
  }
}

function finishLevel(correctWords) {
  levelCompleted = true;
  currentLevelScore = MAX_LEVEL_SCORE;
  levelScores[currentLevelIndex] = currentLevelScore;
  setInputsDisabled(true);
  setVirtualKeyboardDisabled(true);
  checkButton.disabled = true;
  hintButton.disabled = true;

  if (currentLevelIndex === levels.length - 1) {
    updateScore(correctWords, "Hebat! Semua level berhasil diselesaikan.");
    showFinalResult();
    return;
  }

  nextLevelButton.classList.remove("hidden");
  updateScore(correctWords, `Keren! Level ${currentLevelIndex + 1} selesai. Klik Lanjut Level Berikutnya.`);
}

function resetLevel() {
  getAllInputs().forEach((inputElement) => {
    inputElement.value = "";
  });
  clearCheckFeedback();
  removeHintMarks();
  setInputsDisabled(false);
  setVirtualKeyboardDisabled(false);

  currentLevelScore = 0;
  levelCompleted = false;
  levelScores[currentLevelIndex] = 0;
  activeWordNumber = currentWords[0].number;
  activeDirection = currentWords[0].direction;
  activeInputKey = "";
  nextLevelButton.classList.add("hidden");
  checkButton.disabled = false;
  hintButton.disabled = false;

  updateScore(0, `Level ${currentLevelIndex + 1} diulang. Kamu pasti bisa!`);
  selectInitialCell();
}

function giveHint() {
  if (levelCompleted) {
    return;
  }

  clearCheckFeedback();
  const emptyInputs = getAllInputs().filter((inputElement) => inputElement.value === "");

  if (emptyInputs.length === 0) {
    messageTextElement.textContent = "Semua kotak sudah terisi. Sekarang cek jawabanmu.";
    return;
  }

  const randomInput = emptyInputs[Math.floor(Math.random() * emptyInputs.length)];
  const cellData = puzzleCells.get(randomInput.dataset.key);
  randomInput.value = cellData.letter;
  randomInput.closest(".cell").classList.add("hint");
  setActiveInput(randomInput);
  messageTextElement.textContent = "Satu huruf sudah dibantu. Teruskan ya!";
}

function nextLevel() {
  if (!levelCompleted) {
    return;
  }

  if (currentLevelIndex < levels.length - 1) {
    loadLevel(currentLevelIndex + 1);
  } else {
    showFinalResult();
  }
}

function restartGame() {
  levelScores = Array(levels.length).fill(0);
  loadLevel(0);
}

function showFinalResult() {
  const finalScore = getTotalScore();
  finalScoreTextElement.textContent = `Total Skor: ${finalScore} / ${levels.length * MAX_LEVEL_SCORE}`;
  levelIndicatorElement.textContent = "Selesai";
  levelTitleElement.textContent = "Semua Level TTS Ceria SD Selesai";
  gameAreaElement.classList.add("hidden");
  controlButtonsElement.classList.add("hidden");
  virtualKeyboardSection.classList.add("hidden");
  finalResultElement.classList.remove("hidden");
}

function handleCellFocus(event) {
  if (levelCompleted) {
    return;
  }

  activeInputKey = event.target.dataset.key;
  const cellData = puzzleCells.get(event.target.dataset.key);
  const activeWord = getWordByNumber(activeWordNumber);
  const stillInActiveWord = activeWord && cellData.words.some((item) => item.number === activeWord.number);

  if (!stillInActiveWord) {
    const sameDirection = cellData.words.find((item) => item.direction === activeDirection);
    const nextChoice = sameDirection || cellData.words[0];
    activeWordNumber = nextChoice.number;
    activeDirection = nextChoice.direction;
  }

  highlightActiveWord(event.target.dataset.key);
}

function handleCellInput(event) {
  if (levelCompleted) {
    return;
  }

  const inputElement = event.target;
  const cleanValue = inputElement.value.toUpperCase().replace(/[^A-Z]/g, "").slice(-1);
  inputElement.value = cleanValue;
  activeInputKey = inputElement.dataset.key;
  clearCheckFeedback();

  if (cleanValue) {
    inputElement.closest(".cell").classList.remove("hint");
    moveToNextCell(Number(inputElement.dataset.row), Number(inputElement.dataset.col));
  }
}

function handleCellKeydown(event) {
  const row = Number(event.target.dataset.row);
  const col = Number(event.target.dataset.col);

  activeInputKey = event.target.dataset.key;

  if (event.key.length === 1 && /^[a-zA-Z]$/.test(event.key)) {
    event.preventDefault();
    fillLetterInInput(event.target, event.key.toUpperCase());
    return;
  }

  if (event.key.length === 1 && !/^[a-zA-Z]$/.test(event.key)) {
    event.preventDefault();
    return;
  }

  if (event.key === "Backspace") {
    event.preventDefault();
    deleteActiveLetter();
    return;
  }

  const arrowMoves = {
    ArrowUp: [-1, 0, "down"],
    ArrowDown: [1, 0, "down"],
    ArrowLeft: [0, -1, "across"],
    ArrowRight: [0, 1, "across"]
  };

  if (arrowMoves[event.key]) {
    event.preventDefault();
    const [rowStep, colStep, direction] = arrowMoves[event.key];
    activeDirection = direction;
    moveThroughGrid(row, col, rowStep, colStep);
  }
}

function fillActiveLetter(letter) {
  if (levelCompleted) {
    return;
  }

  const inputElement = getActiveInput();

  if (!inputElement) {
    selectInitialCell();
    return;
  }

  fillLetterInInput(inputElement, letter);
}

function fillLetterInInput(inputElement, letter) {
  const cleanLetter = letter.toUpperCase().replace(/[^A-Z]/g, "").slice(0, 1);

  if (!cleanLetter || levelCompleted) {
    return;
  }

  activeInputKey = inputElement.dataset.key;
  inputElement.value = cleanLetter;
  inputElement.closest(".cell").classList.remove("hint");
  clearCheckFeedback();
  setActiveInput(inputElement);
  moveToNextCell(Number(inputElement.dataset.row), Number(inputElement.dataset.col));
}

function deleteActiveLetter() {
  if (levelCompleted) {
    return;
  }

  const inputElement = getActiveInput();

  if (!inputElement) {
    selectInitialCell();
    return;
  }

  clearCheckFeedback();

  if (inputElement.value !== "") {
    inputElement.value = "";
    inputElement.closest(".cell").classList.remove("hint");
    setActiveInput(inputElement);
    return;
  }

  const previousInput = getPreviousInput(Number(inputElement.dataset.row), Number(inputElement.dataset.col));

  if (previousInput) {
    previousInput.value = "";
    previousInput.closest(".cell").classList.remove("hint");
    setActiveInput(previousInput);
  }
}

function clearActiveCell() {
  if (levelCompleted) {
    return;
  }

  const inputElement = getActiveInput();

  if (!inputElement) {
    selectInitialCell();
    return;
  }

  inputElement.value = "";
  inputElement.closest(".cell").classList.remove("hint");
  clearCheckFeedback();
  setActiveInput(inputElement);
}

function moveToNextCell(row, col) {
  const word = getMoveWord(row, col);

  if (!word) {
    return;
  }

  const cells = getWordCells(word);
  const currentIndex = cells.findIndex((cell) => cell.row === row && cell.col === col);
  const nextCell = cells[currentIndex + 1];

  if (nextCell) {
    getInputElement(nextCell.row, nextCell.col).focus();
  }
}

function moveToPreviousCell(row, col) {
  const previousInput = getPreviousInput(row, col);

  if (previousInput) {
    previousInput.focus();
  }
}

function getPreviousInput(row, col) {
  const word = getMoveWord(row, col);

  if (!word) {
    return null;
  }

  const cells = getWordCells(word);
  const currentIndex = cells.findIndex((cell) => cell.row === row && cell.col === col);
  const previousCell = cells[currentIndex - 1];

  if (previousCell) {
    return getInputElement(previousCell.row, previousCell.col);
  }

  return null;
}

function moveThroughGrid(row, col, rowStep, colStep) {
  let nextRow = row + rowStep;
  let nextCol = col + colStep;

  while (nextRow >= 0 && nextRow < rowCount && nextCol >= 0 && nextCol < colCount) {
    if (puzzleCells.has(getCellKey(nextRow, nextCol))) {
      getInputElement(nextRow, nextCol).focus();
      return;
    }

    nextRow += rowStep;
    nextCol += colStep;
  }
}

function selectWord(wordNumber) {
  if (levelCompleted) {
    return;
  }

  const word = getWordByNumber(wordNumber);
  activeWordNumber = word.number;
  activeDirection = word.direction;
  highlightActiveWord();

  const firstEmptyCell = getWordCells(word).find((cell) => getInputElement(cell.row, cell.col).value === "");
  const targetCell = firstEmptyCell || getWordCells(word)[0];
  setActiveInput(getInputElement(targetCell.row, targetCell.col));
}

function selectInitialCell() {
  const firstWord = currentWords[0];
  const firstCell = getWordCells(firstWord)[0];
  setActiveInput(getInputElement(firstCell.row, firstCell.col));
}

function setActiveInput(inputElement) {
  if (!inputElement) {
    return;
  }

  activeInputKey = inputElement.dataset.key;
  inputElement.focus();
  highlightActiveWord(activeInputKey);
}

function highlightActiveWord(activeKey = "") {
  document.querySelectorAll(".cell.playable").forEach((cellElement) => {
    cellElement.classList.remove("active", "in-word");
  });
  document.querySelectorAll(".clue-button").forEach((button) => {
    button.classList.toggle("active", Number(button.dataset.wordNumber) === activeWordNumber);
  });

  const word = getWordByNumber(activeWordNumber);

  if (word) {
    getWordCells(word).forEach((cell) => {
      getCellElement(cell.row, cell.col).classList.add("in-word");
    });
  }

  if (activeKey) {
    const activeCell = document.querySelector(`.cell.playable[data-key="${activeKey}"]`);
    if (activeCell) {
      activeCell.classList.add("active");
    }
  }
}

function clearCheckFeedback() {
  document.querySelectorAll(".cell.playable").forEach((cellElement) => {
    cellElement.classList.remove("correct", "wrong");
  });
  document.querySelectorAll(".clue-button").forEach((button) => {
    button.classList.remove("clue-correct", "clue-wrong");
  });
}

function removeHintMarks() {
  document.querySelectorAll(".cell.playable").forEach((cellElement) => {
    cellElement.classList.remove("hint");
  });
}

function setInputsDisabled(disabled) {
  getAllInputs().forEach((inputElement) => {
    inputElement.disabled = disabled;
  });
}

function setVirtualKeyboardDisabled(disabled) {
  document.querySelectorAll(".key-button, .keyboard-command").forEach((button) => {
    button.disabled = disabled;
  });
}

function getActiveInput() {
  if (activeInputKey) {
    const activeInput = document.querySelector(`input[data-key="${activeInputKey}"]`);

    if (activeInput && !activeInput.disabled) {
      return activeInput;
    }
  }

  const focusedInput = document.activeElement && document.activeElement.matches(".cell.playable input")
    ? document.activeElement
    : null;

  if (focusedInput && !focusedInput.disabled) {
    activeInputKey = focusedInput.dataset.key;
    return focusedInput;
  }

  return getAllInputs().find((inputElement) => !inputElement.disabled) || null;
}

function updateScore(correctWords, message) {
  correctCountElement.textContent = correctWords;
  levelScoreElement.textContent = currentLevelScore;
  totalScoreElement.textContent = getTemporaryTotalScore();
  messageTextElement.textContent = message;
}

function getTemporaryTotalScore() {
  return levelScores.reduce((total, score, index) => {
    if (index === currentLevelIndex && !levelCompleted) {
      return total + currentLevelScore;
    }
    return total + score;
  }, 0);
}

function getTotalScore() {
  return levelScores.reduce((total, score) => total + score, 0);
}

function getMoveWord(row, col) {
  const key = getCellKey(row, col);
  const cellData = puzzleCells.get(key);

  if (!cellData) {
    return null;
  }

  const activeWord = getWordByNumber(activeWordNumber);

  if (activeWord && cellData.words.some((item) => item.number === activeWord.number)) {
    return activeWord;
  }

  const sameDirection = cellData.words.find((item) => item.direction === activeDirection);
  return sameDirection ? getWordByNumber(sameDirection.number) : getWordByNumber(cellData.words[0].number);
}

function getTypedWord(word) {
  return getWordCells(word)
    .map((cell) => getInputElement(cell.row, cell.col).value)
    .join("");
}

function getWordCells(word) {
  return word.answer.split("").map((letter, index) => ({
    row: word.row + (word.direction === "down" ? index : 0),
    col: word.col + (word.direction === "across" ? index : 0)
  }));
}

function getAllInputs() {
  return Array.from(document.querySelectorAll(".cell.playable input"));
}

function getWordByNumber(wordNumber) {
  return currentWords.find((word) => word.number === Number(wordNumber));
}

function getClueButton(wordNumber) {
  return document.querySelector(`.clue-button[data-word-number="${wordNumber}"]`);
}

function getInputElement(row, col) {
  return document.querySelector(`input[data-key="${getCellKey(row, col)}"]`);
}

function getCellElement(row, col) {
  return document.querySelector(`.cell.playable[data-key="${getCellKey(row, col)}"]`);
}

function getCellKey(row, col) {
  return `${row}-${col}`;
}
