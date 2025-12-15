document.addEventListener('DOMContentLoaded', function() {
    const WORD_LENGTH = 5;
    const MAX_GUESSES = 6;
    
    // Simple word list (you can expand this or fetch from an API)
    const WORDS = ['ABOUT', 'ADMIN', 'ARISE', 'AUDIO', 'BRAVE', 'CHEER', 'CLAIM', 'DANCE', 
                   'DREAM', 'EARTH', 'FAITH', 'GLOVE', 'GRACE', 'HEART', 'IMAGE', 'LIGHT', 
                   'MEDIA', 'MUSIC', 'OCEAN', 'PEACE', 'POWER', 'PRESS', 'QUOTE', 'REACH', 
                   'SHARE', 'SHINE', 'SPACE', 'SPORT', 'STORY', 'TRUST', 'TRUTH', 'UNITE', 
                   'VALUE', 'VOICE', 'WATCH', 'WORLD', 'WRITE', 'YOUTH'];
    
    // Global game state (shared across all instances)
    let targetWord = '';
    let currentRow = 0;
    let currentGuess = '';
    let gameOver = false;
    let guesses = [];
    let isActive = false;

    // Initialize game
    function initGame() {
        // Get or set today's word
        const today = new Date().toDateString();
        const savedDate = localStorage.getItem('wordleDate');
        
        if (savedDate !== today) {
            localStorage.setItem('wordleDate', today);
            targetWord = WORDS[Math.floor(Math.random() * WORDS.length)];
            localStorage.setItem('wordleWord', targetWord);
            localStorage.removeItem('wordleState');
            localStorage.removeItem('wordleGuesses');
        } else {
            targetWord = localStorage.getItem('wordleWord') || WORDS[0];
            loadGameState();
        }

        createAllGrids();
        attachKeyboardListeners();
        setupHoverHandlers();
        
        // Restore previous guesses if they exist
        if (guesses.length > 0) {
            restoreGuesses();
        }
    }

    // Setup hover handlers for all containers
    function setupHoverHandlers() {
        document.querySelectorAll('#wordle-container').forEach(container => {
            container.addEventListener('mouseenter', () => {
                isActive = true;
                if (!gameOver) {
                    showMessage('Keyboard active - hover out to deactivate', 2000);
                }
            });

            container.addEventListener('mouseleave', () => {
                isActive = false;
            });
        });
    }

    // Create grids for all game instances
    function createAllGrids() {
        document.querySelectorAll('.wordle-game').forEach(gameEl => {
            const grid = gameEl.querySelector('.game-grid');
            grid.innerHTML = '';
            
            for (let i = 0; i < MAX_GUESSES; i++) {
                const row = document.createElement('div');
                row.className = 'flex justify-center gap-1';
                row.dataset.row = i;
                
                for (let j = 0; j < WORD_LENGTH; j++) {
                    const cell = document.createElement('div');
                    cell.className = 'w-12 h-12 border-2 border-gray-300 flex items-center justify-center text-xl font-bold';
                    cell.dataset.col = j;
                    row.appendChild(cell);
                }
                
                grid.appendChild(row);
            }
        });
    }

    // Attach keyboard listeners to all keyboards
    function attachKeyboardListeners() {
        // On-screen keyboards
        document.querySelectorAll('.key').forEach(key => {
            key.addEventListener('click', () => {
                if (!isActive) return;
                handleInput(key.dataset.key);
            });
        });

        // Physical keyboard - only when active
        document.addEventListener('keydown', (e) => {
            if (!isActive || gameOver) return;
            
            // Prevent default only for game-related keys
            if (e.key === 'Enter' || e.key === 'Backspace' || /^[a-zA-Z]$/.test(e.key)) {
                e.preventDefault();
                
                if (e.key === 'Enter') {
                    handleInput('Enter');
                } else if (e.key === 'Backspace') {
                    handleInput('Backspace');
                } else if (/^[a-zA-Z]$/.test(e.key)) {
                    handleInput(e.key.toUpperCase());
                }
            }
        });
    }

    // Handle input
    function handleInput(key) {
        if (!isActive || gameOver) return;

        if (key === 'Enter') {
            submitGuess();
        } else if (key === 'Backspace') {
            removeLetter();
        } else if (currentGuess.length < WORD_LENGTH) {
            addLetter(key);
        }
    }

    // Add letter to current guess
    function addLetter(letter) {
        if (currentGuess.length < WORD_LENGTH) {
            currentGuess += letter;
            updateDisplay();
        }
    }

    // Remove last letter
    function removeLetter() {
        currentGuess = currentGuess.slice(0, -1);
        updateDisplay();
    }

    // Update display across all game instances
    function updateDisplay() {
        document.querySelectorAll('.wordle-game').forEach(gameEl => {
            const grid = gameEl.querySelector('.game-grid');
            const row = grid.querySelector(`[data-row="${currentRow}"]`);
            if (!row) return;
            
            const cells = row.querySelectorAll('div');
            cells.forEach((cell, index) => {
                cell.textContent = currentGuess[index] || '';
            });
        });
    }

    // Submit guess
    function submitGuess() {
        if (currentGuess.length !== WORD_LENGTH) {
            showMessage('Not enough letters');
            return;
        }

        // Check each letter
        const targetLetters = targetWord.split('');
        const guessLetters = currentGuess.split('');
        const results = new Array(WORD_LENGTH).fill('absent');
        
        // First pass: mark correct positions
        guessLetters.forEach((letter, index) => {
            if (letter === targetLetters[index]) {
                results[index] = 'correct';
                targetLetters[index] = null;
            }
        });
        
        // Second pass: mark present letters
        guessLetters.forEach((letter, index) => {
            if (results[index] === 'absent' && targetLetters.includes(letter)) {
                results[index] = 'present';
                targetLetters[targetLetters.indexOf(letter)] = null;
            }
        });

        // Save this guess
        guesses.push({
            word: currentGuess,
            results: results
        });
        localStorage.setItem('wordleGuesses', JSON.stringify(guesses));
        
        // Apply colors to all game instances
        document.querySelectorAll('.wordle-game').forEach(gameEl => {
            const grid = gameEl.querySelector('.game-grid');
            const row = grid.querySelector(`[data-row="${currentRow}"]`);
            if (!row) return;
            
            const cells = row.querySelectorAll('div');
            cells.forEach((cell, index) => {
                setTimeout(() => {
                    cell.classList.remove('border-gray-300');
                    if (results[index] === 'correct') {
                        cell.classList.add('bg-green-500', 'text-white', 'border-green-500');
                    } else if (results[index] === 'present') {
                        cell.classList.add('bg-yellow-500', 'text-white', 'border-yellow-500');
                    } else {
                        cell.classList.add('bg-gray-400', 'text-white', 'border-gray-400');
                    }
                }, index * 100);
            });
        });

        // Update all keyboards
        guessLetters.forEach((letter, index) => {
            setTimeout(() => {
                updateKeyboard(letter, results[index]);
            }, index * 100);
        });

        // Check win/loss
        if (currentGuess === targetWord) {
            setTimeout(() => {
                showMessage('🎉 Excellent!');
                gameOver = true;
                saveGameState('won');
            }, WORD_LENGTH * 100);
        } else if (currentRow === MAX_GUESSES - 1) {
            setTimeout(() => {
                showMessage(`Word was: ${targetWord}`);
                gameOver = true;
                saveGameState('lost');
            }, WORD_LENGTH * 100);
        } else {
            currentRow++;
            currentGuess = '';
            saveGameState('playing');
        }
    }

    // Update keyboard colors across all instances
    function updateKeyboard(letter, result) {
        document.querySelectorAll(`[data-key="${letter}"]`).forEach(key => {
            const currentClass = key.className;
            
            if (result === 'correct' || !currentClass.includes('bg-green-500')) {
                key.classList.remove('bg-gray-200', 'bg-yellow-500', 'bg-gray-400');
                if (result === 'correct') {
                    key.classList.add('bg-green-500', 'text-white');
                } else if (result === 'present' && !currentClass.includes('bg-green-500')) {
                    key.classList.add('bg-yellow-500', 'text-white');
                } else if (result === 'absent') {
                    key.classList.add('bg-gray-400', 'text-white');
                }
            }
        });
    }

    // Show message across all instances
    function showMessage(text, duration = 2000) {
        document.querySelectorAll('#message').forEach(messageEl => {
            messageEl.textContent = text;
            setTimeout(() => {
                if (messageEl.textContent === text) {
                    messageEl.textContent = '';
                }
            }, duration);
        });
    }

    // Save game state
    function saveGameState(status) {
        localStorage.setItem('wordleState', JSON.stringify({
            currentRow,
            gameOver,
            status
        }));
    }

    // Load game state
    function loadGameState() {
        const state = JSON.parse(localStorage.getItem('wordleState'));
        const savedGuesses = localStorage.getItem('wordleGuesses');
        
        if (state) {
            currentRow = state.currentRow;
            gameOver = state.gameOver;
            
            if (state.status === 'won') {
                showMessage('Already completed today!');
            } else if (state.status === 'lost') {
                showMessage(`Word was: ${targetWord}`);
            }
        }

        if (savedGuesses) {
            guesses = JSON.parse(savedGuesses);
        }
    }

    // Restore previous guesses to all boards
    function restoreGuesses() {
        document.querySelectorAll('.wordle-game').forEach(gameEl => {
            const grid = gameEl.querySelector('.game-grid');
            
            guesses.forEach((guess, rowIndex) => {
                const row = grid.querySelector(`[data-row="${rowIndex}"]`);
                if (!row) return;
                
                const cells = row.querySelectorAll('div');
                
                guess.word.split('').forEach((letter, colIndex) => {
                    cells[colIndex].textContent = letter;
                    cells[colIndex].classList.remove('border-gray-300');
                    
                    if (guess.results[colIndex] === 'correct') {
                        cells[colIndex].classList.add('bg-green-500', 'text-white', 'border-green-500');
                    } else if (guess.results[colIndex] === 'present') {
                        cells[colIndex].classList.add('bg-yellow-500', 'text-white', 'border-yellow-500');
                    } else {
                        cells[colIndex].classList.add('bg-gray-400', 'text-white', 'border-gray-400');
                    }
                });
            });
        });

        // Restore keyboard colors
        guesses.forEach(guess => {
            guess.word.split('').forEach((letter, index) => {
                updateKeyboard(letter, guess.results[index]);
            });
        });
    }

    // Initialize the game once
    initGame();
});