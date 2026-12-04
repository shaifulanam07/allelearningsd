const puzzles = [
  "SELAMAT DATANG DI DUNIA ENKRIPSI!",
  "PECAHKAN KODE RAHASIA INI.",
  "HURUF-HURUF TERSEMBUNYI MENANTI.",
  "UJI KEMAMPUAN DEKODEMU.",
  "TEMUKAN PESAN TERSEMBUNYI.",
];

let currentPuzzleIndex = 0;
let currentEncryption = {};
let currentDecryption = {};
let clueIndexes = [];

function createEncryption() {
  const alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
  const shuffled = alphabet
    .split("")
    .sort(() => Math.random() - 0.5)
    .join("");
  currentEncryption = {};
  currentDecryption = {};

  for (let i = 0; i < alphabet.length; i++) {
    currentEncryption[alphabet[i]] = shuffled[i];
    currentDecryption[shuffled[i]] = alphabet[i];
  }
}

function encryptText(text) {
  return text
    .split("")
    .map((char) => {
      if (char.match(/[A-Z]/)) {
        return currentEncryption[char];
      }
      return char;
    })
    .join("");
}

function generateClueIndexes(length) {
  let totalClues = Math.floor(length * 0.6);
  let indexes = new Set();

  while (indexes.size < totalClues) {
    let randomIndex = Math.floor(Math.random() * length);
    indexes.add(randomIndex);
  }

  return Array.from(indexes);
}

function showPuzzleWithClues() {
  const puzzleText = puzzles[currentPuzzleIndex];
  const encryptedText = encryptText(puzzleText);

  const puzzleContainer = document.getElementById("puzzleContainer");
  puzzleContainer.innerHTML = "";

  clueIndexes = generateClueIndexes(puzzleText.replace(/[^A-Z]/g, "").length);

  const encryptedRow = document.createElement("div");
  encryptedRow.classList.add("text-row");

  const clueRow = document.createElement("div");
  clueRow.classList.add("text-row", "clue-row");

  let letterCount = 0;

  encryptedText.split("").forEach((char, index) => {
    const encryptedSpan = document.createElement("span");
    encryptedSpan.textContent = char;
    encryptedSpan.classList.add("letter");
    encryptedRow.appendChild(encryptedSpan);

    const clueSpan = document.createElement("span");

    if (puzzleText[index].match(/[A-Z]/)) {
      if (clueIndexes.includes(letterCount)) {
        clueSpan.textContent = puzzleText[index];
      } else {
        clueSpan.textContent = " ";
      }
      letterCount++;
    } else {
      clueSpan.textContent = puzzleText[index];
    }

    clueSpan.classList.add("letter", "clue-letter");
    clueRow.appendChild(clueSpan);
  });

  puzzleContainer.appendChild(encryptedRow);
  puzzleContainer.appendChild(clueRow);
}

function initPuzzle() {
  createEncryption();
  showPuzzleWithClues();
  document.getElementById("letterInput").value = "";
  document.getElementById("letterMessage").textContent = "";
  document.querySelector(".next-button").style.display = "none";
}

function nextPuzzle() {
  currentPuzzleIndex = (currentPuzzleIndex + 1) % puzzles.length;
  initPuzzle();
}

function checkLetterAnswer() {
  const input = document.getElementById("letterInput").value.toUpperCase();
  const messageDiv = document.getElementById("letterMessage");

  if (input === puzzles[currentPuzzleIndex]) {
    messageDiv.textContent = "Benar! Selamat Kamu Berhasil";
    messageDiv.className = "message success";
    document.querySelector(".next-button").style.display = "block";
  } else {
    messageDiv.textContent = "Coba Lagi!";
    messageDiv.className = "message error";
  }
}

document.addEventListener("DOMContentLoaded", initPuzzle);
