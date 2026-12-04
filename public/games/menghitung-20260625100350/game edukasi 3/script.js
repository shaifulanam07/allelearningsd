// Game Data
const ingredients = [
    { id: 'bread', name: 'Bread', icon: '🍞' },
    { id: 'meat', name: 'Meat', icon: '🥩' },
    { id: 'cheese', name: 'Cheese', icon: '🧀' },
    { id: 'apple', name: 'Apple', icon: '🍎' },
    { id: 'milk', name: 'Milk', icon: '🥛' },
    { id: 'strawberry', name: 'Strawberry', icon: '🍓' }
];

const recipes = {
    'Burger': { 
        icon: '🍔', 
        req: ['bread', 'meat'],
        riddles: [
            "I am hungry! I want a hot meal with <span class='highlight-food'>meat</span>.",
            "Can I get something with bread and <span class='highlight-food'>beef</span>?"
        ]
    },
    'Cheeseburger': { 
        icon: '🍔', 
        req: ['bread', 'meat', 'cheese'],
        riddles: [
            "I need a big meal! Bread, meat, and something <span class='highlight-food'>yellow</span>.",
            "I want a burger, but please add <span class='highlight-food'>cheese</span>!"
        ]
    },
    'Apple Juice': { 
        icon: '🧃', 
        req: ['apple', 'milk'],
        riddles: [
            "I am <span class='highlight-food'>thirsty</span>. I want a drink from a red fruit.",
            "Can you blend an <span class='highlight-food'>apple</span> with milk?"
        ]
    },
    'Strawberry Milk': { 
        icon: '🥤', 
        req: ['strawberry', 'milk'],
        riddles: [
            "I want a <span class='highlight-food'>pink drink</span>! I love strawberries.",
            "I am thirsty. Give me something <span class='highlight-food'>sweet and cold</span> with berries."
        ]
    },
    'Cake': { 
        icon: '🍰', 
        req: ['bread', 'strawberry', 'milk'],
        riddles: [
            "It's my birthday! I want something <span class='highlight-food'>sweet and soft</span>.",
            "Can you bake something with bread, milk, and <span class='highlight-food'>strawberries</span>?"
        ]
    }
};

const customerEmojis = ['🧑‍🦱', '👩‍🦰', '👨‍🦲', '👧', '👦', '👵', '👴', '👱‍♀️'];

// State
let score = 0;
let lives = 3;
let board = [];
let cookedFood = null;
let gameInterval;
let spawnInterval;

// Level System
let currentDay = 1;
let customersServed = 0;
const CUSTOMERS_PER_DAY = 5;

const seats = [
    { active: false, order: null, patience: 100, el: document.getElementById('seat-0') },
    { active: false, order: null, patience: 100, el: document.getElementById('seat-1') },
    { active: false, order: null, patience: 100, el: document.getElementById('seat-2') },
    { active: false, order: null, patience: 100, el: document.getElementById('seat-3') }
];

// Elements
const scoreEl = document.getElementById('score');
const livesEl = document.getElementById('lives');
const boardEl = document.getElementById('cutting-board');
const gridEl = document.getElementById('ingredients-grid');
const dayDisplayEl = document.getElementById('current-day-display');
const posterEl = document.getElementById('recipe-poster');

// Init UI
function initGrid() {
    gridEl.innerHTML = '';
    ingredients.forEach(ing => {
        let btn = document.createElement('div');
        btn.className = 'ing-btn';
        btn.innerHTML = `<div class="ing-icon">${ing.icon}</div><div class="ing-name">${ing.name}</div>`;
        btn.onclick = () => addIngredient(ing.id, ing.icon);
        gridEl.appendChild(btn);
    });
}

function updateLives() {
    livesEl.innerText = '❤️'.repeat(lives) + '💔'.repeat(3 - lives);
}

// Menu Nav
window.quitToMenu = () => {
    clearInterval(gameInterval); clearInterval(spawnInterval);
    document.getElementById('game-screen').classList.remove('active');
    document.getElementById('end-screen').classList.remove('active');
    document.getElementById('day-screen').classList.remove('active');
    document.getElementById('start-screen').classList.add('active');
}

window.startGame = () => {
    score = 0; lives = 3; currentDay = 1; customersServed = 0;
    document.getElementById('start-screen').classList.remove('active');
    document.getElementById('end-screen').classList.remove('active');
    showDayScreen();
}

function showDayScreen() {
    clearInterval(gameInterval); clearInterval(spawnInterval);
    document.getElementById('game-screen').classList.remove('active');
    document.getElementById('day-screen').classList.add('active');
    
    document.getElementById('day-title-num').innerText = currentDay;
    
    let desc = "Easy Mode. Read the poster and look at the shadows.";
    if(currentDay === 2) desc = "Normal Mode. No more shadows! Read the text carefully.";
    if(currentDay === 3) desc = "Hard Mode. Customers are impatient! Be quick.";
    if(currentDay === 4) desc = "Expert Mode. The recipe poster is GONE. Trust your memory!";
    if(currentDay >= 5) desc = "Master Chef Mode. Extreme speed required!";
    
    document.getElementById('day-description').innerText = desc;
}

window.startDay = () => {
    document.getElementById('day-screen').classList.remove('active');
    document.getElementById('game-screen').classList.add('active');
    
    clearBoard();
    scoreEl.innerText = score; 
    updateLives();
    dayDisplayEl.innerText = currentDay;
    seats.forEach(s => resetSeat(s));
    
    // Apply Level Modifiers
    if(currentDay >= 4) {
        posterEl.classList.add('hidden-poster');
    } else {
        posterEl.classList.remove('hidden-poster');
    }
    
    initGrid();
    
    gameInterval = setInterval(gameTick, 100);
    spawnInterval = setInterval(trySpawnCustomer, 2500 - (currentDay * 200)); // spawns faster each day
    trySpawnCustomer();
}

function endGame() {
    clearInterval(gameInterval); clearInterval(spawnInterval);
    document.getElementById('final-score').innerText = score;
    document.getElementById('game-screen').classList.remove('active');
    document.getElementById('end-screen').classList.add('active');
}

// Mechanics
function gameTick() {
    let drainSpeed = 0.4;
    if(currentDay >= 3) drainSpeed = 0.7;
    if(currentDay >= 5) drainSpeed = 1.0;
    
    seats.forEach((seat, idx) => {
        if(seat.active) {
            seat.patience -= drainSpeed;
            updatePatienceBar(seat);
            if(seat.patience <= 0) {
                handleFail(idx, 'timeout');
            }
        }
    });
}

function trySpawnCustomer() {
    let inactive = seats.filter(s => !s.active);
    if(inactive.length > 0) {
        let seat = inactive[Math.floor(Math.random() * inactive.length)];
        spawnCustomer(seat);
    }
}

function spawnCustomer(seat) {
    seat.active = true;
    seat.patience = 100;
    
    let recipeNames = Object.keys(recipes);
    seat.order = recipeNames[Math.floor(Math.random() * recipeNames.length)];
    
    let riddlesList = recipes[seat.order].riddles;
    let riddleText = riddlesList[Math.floor(Math.random() * riddlesList.length)];
    
    const customerEl = seat.el.querySelector('.customer');
    customerEl.innerText = customerEmojis[Math.floor(Math.random() * customerEmojis.length)];
    customerEl.className = 'customer';
    seat.el.querySelector('p').innerHTML = riddleText;
    
    const silhouette = seat.el.querySelector('.food-silhouette');
    silhouette.innerText = recipes[seat.order].icon;
    
    // Day 2 rules: Hide silhouette
    if(currentDay >= 2) {
        silhouette.classList.add('hidden');
    } else {
        silhouette.classList.remove('hidden');
    }
    
    updatePatienceBar(seat);
    
    customerEl.classList.remove('hidden');
    seat.el.querySelector('.patience-container').classList.remove('hidden');
    setTimeout(() => seat.el.querySelector('.speech-bubble').classList.remove('hidden'), 200);
}

function updatePatienceBar(seat) {
    let bar = seat.el.querySelector('.patience-bar');
    bar.style.width = seat.patience + '%';
    if(seat.patience > 50) bar.style.background = '#2ecc71';
    else if(seat.patience > 20) bar.style.background = '#f1c40f';
    else bar.style.background = '#e74c3c';
}

function resetSeat(seat) {
    seat.active = false;
    seat.el.querySelector('.customer').classList.add('hidden');
    seat.el.querySelector('.speech-bubble').classList.add('hidden');
    seat.el.querySelector('.patience-container').classList.add('hidden');
}

// Cooking System (Auto-Cook)
function addIngredient(id, icon) {
    if(cookedFood) return;
    if(board.length >= 4) return;
    
    board.push(id);
    renderBoard();
    autoCheckRecipe();
}

function renderBoard() {
    boardEl.innerHTML = '';
    board.forEach(id => {
        let ing = ingredients.find(i => i.id === id);
        let item = document.createElement('div');
        item.className = 'prep-item';
        item.innerText = ing.icon;
        boardEl.appendChild(item);
    });
}

function autoCheckRecipe() {
    let sortedBoard = [...board].sort().join(',');
    
    let matchFound = null;
    for(const [name, data] of Object.entries(recipes)) {
        let req = [...data.req].sort().join(',');
        if(sortedBoard === req) {
            matchFound = name;
            break;
        }
    }
    
    if(matchFound) {
        cookedFood = matchFound;
        boardEl.innerHTML = ''; 
        let item = document.createElement('div');
        item.className = 'prep-item';
        item.innerText = recipes[matchFound].icon;
        item.style.filter = "drop-shadow(0 0 20px #FFD166)"; 
        boardEl.appendChild(item);
    } else if (board.length >= 4) {
        cookedFood = "Burnt";
        boardEl.innerHTML = ''; 
        let item = document.createElement('div');
        item.className = 'prep-item';
        item.innerText = "💩"; 
        boardEl.appendChild(item);
    }
}

window.clearBoard = () => {
    board = [];
    cookedFood = null;
    boardEl.innerHTML = '';
}

// Serving System
window.serveCustomer = (idx) => {
    const seat = seats[idx];
    if(!seat.active || !cookedFood) return;
    
    const customerEl = seat.el.querySelector('.customer');
    
    if(cookedFood === seat.order) {
        score += recipes[seat.order].req.length * 30;
        scoreEl.innerText = score;
        showFloatingScore(`+${recipes[seat.order].req.length * 30}`, seat.el);
        
        customerEl.classList.add('happy');
        clearBoard();
        
        customersServed++;
        setTimeout(() => {
            resetSeat(seat);
            checkLevelProgress();
        }, 500);
        
    } else {
        showFloatingScore('Wrong!', seat.el, true);
        customerEl.classList.remove('happy', 'sad');
        void customerEl.offsetWidth;
        customerEl.classList.add('sad');
    }
}

function checkLevelProgress() {
    if(customersServed >= CUSTOMERS_PER_DAY) {
        currentDay++;
        customersServed = 0;
        showDayScreen();
    }
}

function handleFail(idx, reason) {
    const seat = seats[idx];
    seat.active = false;
    lives--; updateLives();
    
    showFloatingScore('Angry!', seat.el, true);
    seat.el.querySelector('.customer').classList.add('sad');
    setTimeout(() => resetSeat(seat), 500);
    
    if(lives <= 0) setTimeout(endGame, 500);
}

function showFloatingScore(text, parent, isNegative=false) {
    let el = document.createElement('div');
    el.className = `floating-score ${isNegative ? 'negative' : ''}`;
    el.innerText = text;
    parent.appendChild(el);
    setTimeout(() => el.remove(), 1000);
}
