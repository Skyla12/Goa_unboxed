<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speak Konkani - Goa Unboxed</title>
    <link rel="stylesheet" href="../css/project.css">
    <link rel="stylesheet" href="../css/speak.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <header>
        <nav class="navbar">
            <a href="../project.html" class="logo">
                <img src="../images/logobg.png" alt="Goa Unboxed Logo">
                <span>Goa Unboxed</span>
            </a>
            <div class="nav-right">
                <ul class="nav-links">
                    <li><a href="../project.html">Home</a></li>
                    <li><a href="map.php">Heritage Map</a></li>
                    <li><a href="speak.php" class="active-page">Speak Konkani</a></li>
                    <li><a href="../content.html">Community</a></li>
                </ul>
                <div class="user-pill" id="user-pill">
                    <a class="pill-login" href="../login.html">Log in</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="konkani-page-container">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <h1>Learn to Speak Konkani</h1>
                <p class="hero-subtitle">Master common phrases with our interactive flashcards and quizzes</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Common Phrases</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Quiz Questions</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Interactive</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Learning Modules Grid -->
        <section class="learning-modules">
            <div class="module-card phrase-module">
                <div class="module-header">
                    <div class="module-icon">📚</div>
                    <h2>Phrase of the Day</h2>
                </div>
                <div class="phrase-card">
                    <p class="konkani-text">Dev Borem Korum</p>
                    <p class="pronunciation">[De-v Bo-rem Ko-room]</p>
                    <p class="english-translation">Thank You (May God do good for you)</p>
                </div>
            </div>

            <div class="module-card flashcards-module">
                <div class="module-header">
                    <div class="module-icon">🔄</div>
                    <h2>Interactive Flashcards</h2>
                </div>
                <div class="flashcard-grid">
                    <div class="flashcard-container">
                        <div class="flashcard">
                            <div class="card-front">Hello</div>
                            <div class="card-back">
                                <p class="konkani-text">Namaskar</p>
                                <p class="pronunciation">[Na-mas-kar]</p>
                            </div>
                        </div>
                    </div>
                    <div class="flashcard-container">
                        <div class="flashcard">
                            <div class="card-front">How are you?</div>
                            <div class="card-back">
                                <p class="konkani-text">Kitem Kortai?</p>
                                <p class="pronunciation">[Ki-tem Kor-tai]</p>
                            </div>
                        </div>
                    </div>
                    <div class="flashcard-container">
                        <div class="flashcard">
                            <div class="card-front">What is your name?</div>
                            <div class="card-back">
                                <p class="konkani-text">Tuggel Naav Kitem?</p>
                                <p class="pronunciation">[Too-gel Naav Ki-tem]</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Simple Quiz Section -->
        <section class="simple-quiz-section">
            <div class="simple-quiz-header">
                <h2 id="quiz-question">🧠 Loading question...</h2>
                <p id="voice-instruction">Speak your answer aloud – we’ll capture it for you.</p>
            </div>
            <div class="simple-quiz-container">
                <div class="answer-preview">
                    <label for="answer-input">Recognized answer</label>
                    <div class="input-with-mic">
                        <input type="text" id="answer-input" class="answer-input" placeholder="Your spoken answer will appear here">
                        <button type="button" class="voice-icon-btn" id="voice-toggle" onclick="toggleVoiceInput()" aria-label="Start or stop voice input">
                            <span aria-hidden="true">🎙️</span>
                            <span class="sr-only">Start or stop voice input</span>
                        </button>
                    </div>
                </div>

                <div class="voice-status" id="voice-status">Tap the mic to answer using your voice.</div>

                <div class="voice-actions">
                    <button onclick="checkAnswer()" class="check-button">Submit Answer</button>
                    <button onclick="loadNewQuestion()" class="new-question-button">New Question</button>
                </div>

                <p class="voice-note" id="voice-note">No microphone? You can still type in the box above and tap Submit.</p>
                <p id="feedback" class="feedback-message"></p>
            </div>
        </section>

        <!-- Advanced Quiz Section -->
        <section class="quiz-section">
            <div class="quiz-header">
                <div class="quiz-title">
                    <h2>🧠 Advanced Konkani Quiz</h2>
                    <p>Take our multiple choice quiz to test your Konkani skills</p>
                </div>
                <div class="quiz-features">
                    <span class="feature-tag">Randomized Questions</span>
                    <span class="feature-tag">Instant Feedback</span>
                    <span class="feature-tag">Progress Tracking</span>
                </div>
            </div>
            <div id="quiz-container" class="quiz-container">
            </div>
        </section>
    </main>
    
    <footer class="site-footer">
        <div class="footer-compact" style="text-align:center;">
            <span>&copy; 2025 Goa Unboxed. All rights reserved.</span>
        </div>
    </footer>

    <script>
        let simpleQuizQuestions = [];
        let currentQuestion = null;
        let currentQuestionIndex = 0;
        let recognition = null;
        let isListening = false;
        let micStream = null;

        function initVoiceRecognition() {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const voiceToggle = document.getElementById('voice-toggle');
            const statusEl = document.getElementById('voice-status');
            const noteEl = document.getElementById('voice-note');

            if (!SpeechRecognition) {
                statusEl.textContent = 'Speech recognition is not supported in this browser. Please type your answer.';
                voiceToggle.disabled = true;
                noteEl.textContent = 'Your browser does not support voice input – please type instead.';
                return;
            }

            recognition = new SpeechRecognition();
            recognition.lang = 'en-IN';
            recognition.interimResults = true;
            recognition.maxAlternatives = 3;
            recognition.continuous = false;

            recognition.onstart = () => {
                isListening = true;
                voiceToggle.textContent = '🛑 Stop Listening';
                voiceToggle.classList.add('listening');
                statusEl.textContent = 'Listening... speak your answer now.';
            };

            recognition.onerror = (event) => {
                console.error('Speech recognition error:', event.error);
                statusEl.textContent = event.error === 'no-speech'
                    ? 'No speech detected. Tap the mic and try again.'
                    : `Error: ${event.error}. Please try again or type.`;
                stopVoiceInput();
            };

            recognition.onend = () => {
                if (isListening) {
                    stopVoiceInput();
                    statusEl.textContent = 'Stopped listening. Tap the mic to try again.';
                }
            };

            recognition.onresult = (event) => {
                let interimTranscript = '';
                let finalTranscript = '';

                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const result = event.results[i];
                    if (result.isFinal) {
                        finalTranscript += result[0].transcript + ' ';
                    } else {
                        interimTranscript += result[0].transcript;
                    }
                }

                const transcript = (finalTranscript || interimTranscript).trim();
                document.getElementById('answer-input').value = transcript;

                if (finalTranscript.trim().length > 0) {
                    statusEl.textContent = 'Got it! Review the text and hit Submit.';
                    stopVoiceInput();
                } else {
                    statusEl.textContent = 'Listening... keep speaking';
                }

                if (!transcript) {
                    statusEl.textContent = 'We didn\'t catch anything. Try speaking a bit louder or closer to the mic.';
                    stopVoiceInput();
                }
            };
        }

        function toggleVoiceInput() {
            if (!recognition) {
                initVoiceRecognition();
                if (!recognition) return;
            }

            if (isListening) {
                stopVoiceInput();
            } else {
                startVoiceInput();
            }
        }

        async function startVoiceInput() {
            if (!recognition) return;
            const statusEl = document.getElementById('voice-status');

            try {
                if (navigator.mediaDevices?.getUserMedia) {
                    statusEl.textContent = 'Preparing microphone...';
                    if (!micStream) {
                        micStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    }
                }
                recognition.start();
            } catch (e) {
                console.warn('Unable to start recognition', e);
                statusEl.textContent = e.name === 'NotAllowedError'
                    ? 'Microphone access blocked. Please allow access or type your answer.'
                    : 'Could not access microphone. Try again or type your answer.';
            }
        }

        function stopVoiceInput() {
            if (!recognition) return;
            recognition.stop();
            isListening = false;
            if (micStream) {
                micStream.getTracks().forEach(track => track.stop());
                micStream = null;
            }
            const voiceToggle = document.getElementById('voice-toggle');
            if (voiceToggle) {
                voiceToggle.textContent = '🎙️ Start Listening';
                voiceToggle.classList.remove('listening');
            }
        }

        function loadNewQuestion() {
            if (!simpleQuizQuestions.length) {
                document.getElementById("quiz-question").innerHTML = "No questions available.";
                return;
            }
            currentQuestionIndex = Math.floor(Math.random() * simpleQuizQuestions.length);
            currentQuestion = simpleQuizQuestions[currentQuestionIndex];
            
            document.getElementById("quiz-question").innerHTML = `🧠 ${currentQuestion.question_text}`;
            document.getElementById("feedback").innerHTML = "";
            document.getElementById("feedback").className = "feedback-message";
            document.getElementById("answer-input").value = "";
            document.getElementById("quiz-question").style.animation = "fadeIn 0.5s ease-in";
        }

        function checkAnswer() {
            const userAnswer = document.getElementById("answer-input").value.trim();
            const feedbackElement = document.getElementById("feedback");
            
            if (!currentQuestion) {
                feedbackElement.innerHTML = "Please load a question first!";
                feedbackElement.className = "feedback-message";
                return;
            }
            
            if (userAnswer === "") {
                feedbackElement.innerHTML = "Please enter an answer!";
                feedbackElement.className = "feedback-message";
                return;
            }
            
            const correct = (currentQuestion.options.find(o => o.is_correct) || {}).option_text || "";
            const correctAnswer = correct.toLowerCase().replace(/[^a-z0-9]/g, '');
            const userAnswerClean = userAnswer.toLowerCase().replace(/[^a-z0-9]/g, '');
            
            if (userAnswerClean === correctAnswer) {
                feedbackElement.innerHTML = "✓ Correct! Great job!";
                feedbackElement.className = "feedback-message correct";
            } else {
                feedbackElement.innerHTML = `✗ Sorry! The correct answer is "${correct}". Try again!`;
                feedbackElement.className = "feedback-message incorrect";
            }
        }

        class KonkaniQuiz {
            constructor(questions) {
                this.questions = Array.isArray(questions) ? questions.map(q => {
                    const options = Array.isArray(q.options) ? q.options.map(o => o.option_text) : [];
                    const correctIndex = Array.isArray(q.options) ? q.options.findIndex(o => o.is_correct) : -1;
                    return {
                        question: q.question_text,
                        options,
                        correct: correctIndex,
                        explanation: q.explanation || ''
                    };
                }) : [];
                
                this.currentQuestionIndex = 0;
                this.score = 0;
                this.answeredQuestions = [];
                
                this.init();
            }
            
            init() {
                this.shuffleQuestions();
                this.renderQuestion();
            }
            
            shuffleQuestions() {
                for (let i = this.questions.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [this.questions[i], this.questions[j]] = [this.questions[j], this.questions[i]];
                }
            }
            
            renderQuestion() {
                const questionContainer = document.getElementById('quiz-container');
                const currentQuestion = this.questions[this.currentQuestionIndex];
                
                if (!currentQuestion) {
                    questionContainer.innerHTML = '<p>No quiz questions available.</p>';
                    return;
                }

                questionContainer.innerHTML = `
                    <div class="quiz-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: ${((this.currentQuestionIndex + 1) / this.questions.length) * 100}%"></div>
                        </div>
                        <span class="progress-text">Question ${this.currentQuestionIndex + 1} of ${this.questions.length}</span>
                    </div>
                    
                    <div class="question-container">
                        <h3 class="question">${currentQuestion.question}</h3>
                        <div class="answer-options">
                            ${currentQuestion.options.map((option, index) => `
                                <div class="option-container">
                                    <input type="radio" id="option-${index}" name="answer" value="${index}">
                                    <label for="option-${index}" class="option">${option}</label>
                                </div>
                            `).join('')}
                        </div>
                        
                        <div class="quiz-actions">
                            <button type="button" class="submit-btn quiz-submit-btn" disabled>Submit Answer</button>
                            <button type="button" class="next-btn quiz-next-btn" style="display: none;">Next Question</button>
                        </div>
                        
                        <div class="feedback-container quiz-feedback-container" style="display: none;">
                            <div class="feedback-content">
                                <div class="feedback-icon"></div>
                                <div>
                                    <div class="feedback-text"></div>
                                    <div class="explanation"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                this.setupQuestionEventListeners();
            }
            
            setupQuestionEventListeners() {
                const options = document.querySelectorAll('input[name="answer"]');
                const submitBtn = document.querySelector('.quiz-submit-btn');
                const nextBtn = document.querySelector('.quiz-next-btn');
                
                options.forEach(option => {
                    option.addEventListener('change', () => {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = '1';
                        }
                    });
                });
                
                if (submitBtn) {
                    submitBtn.onclick = () => {
                        this.checkAnswer();
                    };
                }
                
                if (nextBtn) {
                    nextBtn.onclick = () => {
                        this.nextQuestion();
                    };
                }
            }
            
            checkAnswer() {
                const selectedOption = document.querySelector('input[name="answer"]:checked');
                if (!selectedOption) return;
                
                const selectedIndex = parseInt(selectedOption.value);
                const currentQuestion = this.questions[this.currentQuestionIndex];
                const isCorrect = selectedIndex === currentQuestion.correct;
                
                document.querySelectorAll('input[name="answer"]').forEach(input => {
                    input.disabled = true;
                });
                
                document.querySelectorAll('.option').forEach(label => {
                    label.style.pointerEvents = 'none';
                });
                
                this.showFeedback(isCorrect, selectedIndex, currentQuestion);
                
                if (isCorrect) {
                    this.score++;
                }
                
                this.answeredQuestions.push({
                    question: currentQuestion.question,
                    selectedAnswer: selectedIndex,
                    correctAnswer: currentQuestion.correct,
                    isCorrect: isCorrect
                });
                
                const submitBtn = document.querySelector('.quiz-submit-btn');
                const nextBtn = document.querySelector('.quiz-next-btn');
                
                if (submitBtn) {
                    submitBtn.style.display = 'none';
                }
                if (nextBtn) {
                    nextBtn.style.display = 'inline-block';
                }
            }
            
            showFeedback(isCorrect, selectedIndex, question) {
                const feedbackContainer = document.querySelector('.quiz-feedback-container');
                const feedbackIcon = feedbackContainer.querySelector('.feedback-icon');
                const feedbackText = feedbackContainer.querySelector('.feedback-text');
                const explanation = feedbackContainer.querySelector('.explanation');
                
                const selectedLabel = document.querySelector(`label[for="option-${selectedIndex}"]`);
                const correctLabel = document.querySelector(`label[for="option-${question.correct}"]`);
                
                if (selectedLabel) {
                    if (isCorrect) {
                        selectedLabel.style.backgroundColor = '#4CAF50';
                        selectedLabel.style.color = 'white';
                        selectedLabel.style.borderColor = '#4CAF50';
                    } else {
                        selectedLabel.style.backgroundColor = '#f44336';
                        selectedLabel.style.color = 'white';
                        selectedLabel.style.borderColor = '#f44336';
                    }
                }
                if (!isCorrect && correctLabel) {
                    correctLabel.style.backgroundColor = '#4CAF50';
                    correctLabel.style.color = 'white';
                    correctLabel.style.borderColor = '#4CAF50';
                }
                
                feedbackIcon.innerHTML = isCorrect ? '✓' : '✗';
                feedbackIcon.className = `feedback-icon ${isCorrect ? 'correct' : 'incorrect'}`;
                
                feedbackText.textContent = isCorrect ? 'Correct! Well done!' : 'Not quite right.';
                feedbackText.className = `feedback-text ${isCorrect ? 'correct' : 'incorrect'}`;
                
                explanation.textContent = question.explanation || '';
                
                feedbackContainer.style.display = 'block';
                feedbackContainer.style.opacity = '0';
                
                setTimeout(() => {
                    feedbackContainer.style.opacity = '1';
                }, 100);
            }
            
            nextQuestion() {
                this.currentQuestionIndex++;
                
                if (this.currentQuestionIndex < this.questions.length) {
                    this.renderQuestion();
                } else {
                    this.showResults();
                }
            }
            
            showResults() {
                const questionContainer = document.getElementById('quiz-container');
                const percentage = this.questions.length ? Math.round((this.score / this.questions.length) * 100) : 0;
                
                let message = '';
                let emoji = '';
                
                if (percentage >= 80) {
                    message = 'Excellent! You\'re a Konkani expert!';
                    emoji = '🎉';
                } else if (percentage >= 60) {
                    message = 'Good job! Keep practicing!';
                    emoji = '👍';
                } else {
                    message = 'Keep learning! Practice makes perfect!';
                    emoji = '📚';
                }
                
                questionContainer.innerHTML = `
                    <div class="results-container">
                        <div class="results-header">
                            <div class="results-emoji">${emoji}</div>
                            <h2>Quiz Complete!</h2>
                            <p class="results-message">${message}</p>
                        </div>
                        
                        <div class="score-display">
                            <div class="score-circle">
                                <span class="score-number">${this.score}</span>
                                <span class="score-total">/${this.questions.length}</span>
                            </div>
                            <div class="percentage">${percentage}%</div>
                        </div>
                        
                        <div class="results-actions">
                            <button class="restart-btn quiz-restart-btn">Take Quiz Again</button>
                            <button class="review-btn quiz-review-btn">Review Answers</button>
                        </div>
                        
                        <div class="review-section quiz-review-section" style="display: none;">
                            <h3>Answer Review</h3>
                            <div class="review-list">
                                ${this.answeredQuestions.map((item, index) => `
                                    <div class="review-item ${item.isCorrect ? 'correct' : 'incorrect'}">
                                        <div class="review-question">${this.questions[index].question}</div>
                                        <div class="review-answer">
                                            Your answer: ${this.questions[index].options[item.selectedAnswer]}
                                            ${!item.isCorrect ? `<br>Correct answer: ${this.questions[index].options[item.correctAnswer]}` : ''}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                `;
                
                const restartBtn = document.querySelector('.quiz-restart-btn');
                const reviewBtn = document.querySelector('.quiz-review-btn');
                
                if (restartBtn) {
                    restartBtn.onclick = () => {
                        this.restartQuiz();
                    };
                }
                
                if (reviewBtn) {
                    reviewBtn.onclick = () => {
                        const reviewSection = document.querySelector('.quiz-review-section');
                        reviewSection.style.display = reviewSection.style.display === 'none' ? 'block' : 'none';
                    };
                }
            }
            
            restartQuiz() {
                this.currentQuestionIndex = 0;
                this.score = 0;
                this.answeredQuestions = [];
                this.shuffleQuestions();
                this.renderQuestion();
            }
        }

        async function initQuizzes() {
            try {
                const res = await fetch('../api/get_quiz.php', { cache: 'no-store' });
                const data = await res.json();
                const questions = Array.isArray(data) ? data : [];

                // Simple quiz: use questions with a correct option as the answer
                simpleQuizQuestions = questions.filter(q => Array.isArray(q.options) && q.options.some(o => o.is_correct));
                loadNewQuestion();
                initVoiceRecognition();

                // Advanced quiz
                new KonkaniQuiz(questions);

            } catch (e) {
                console.error('Failed to load quiz', e);
                document.getElementById("quiz-question").innerHTML = "Failed to load question.";
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            initQuizzes();
        });
    </script>
    <script>
        let isAuthenticated = false;
        let userProfile = null;

        async function checkAuthStatus() {
            try {
                const res = await fetch('../api/auth_status.php', {
                    cache: 'no-store',
                    credentials: 'include'
                });
                const payload = await res.json();
                isAuthenticated = payload.authenticated === true;
                userProfile = payload.user || null;
            } catch (error) {
                console.warn('Unable to fetch auth status', error);
                isAuthenticated = false;
                userProfile = null;
            }
            updateUserPill();
        }

        function updateUserPill() {
            const pill = document.getElementById('user-pill');
            if (!pill) return;

            if (!isAuthenticated) {
                pill.innerHTML = '<a class="pill-login" href="../login.html">Log in</a>';
                return;
            }

            const initials = (userProfile?.name || 'Member')
                .split(' ')
                .map(part => part.charAt(0))
                .join('')
                .slice(0, 2)
                .toUpperCase();

            pill.innerHTML = `
                <div class="pill-avatar">${initials}</div>
                <div class="pill-info">
                    <span class="pill-name">${userProfile?.name || 'Member'}</span>
                    <button class="pill-logout" onclick="logout()">Log out</button>
                </div>`;
        }

        async function logout() {
            try {
                await fetch('../api/logout.php', { method: 'POST', credentials: 'include' });
            } catch (error) {
                console.error('Logout failed', error);
            }
            isAuthenticated = false;
            userProfile = null;
            updateUserPill();
        }

        document.addEventListener('DOMContentLoaded', checkAuthStatus);
    </script>
</body>
</html>
