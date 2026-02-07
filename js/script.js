// Wait for the HTML document to be fully loaded
document.addEventListener('DOMContentLoaded', () => {

    // --- PART 1: GET ELEMENTS ---
    const questionsList = document.getElementById('questions-list');
    const submitButton = document.getElementById('submit-btn');
    const quizContainer = document.getElementById('quiz-container');

    // --- PART 2: FETCH AND DISPLAY QUIZ ---
    // Add a random number to the URL to guarantee we get a fresh copy
    let quizQuestions = [];
    fetch(`api/get_quiz.php?t=${Date.now()}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(questions => {
            console.log('Data from PHP:', questions);
            quizQuestions = Array.isArray(questions) ? questions : [];
            displayQuestions(quizQuestions);
        })
        .catch(error => {
            console.error('Error fetching quiz:', error);
            questionsList.innerHTML = '<p>Error loading quiz. Please try again later.</p>';
        });

    // --- PART 3: ADD SUBMIT BUTTON LISTENER ---
    // Check if the button was actually found
    if (submitButton) {
        submitButton.addEventListener('click', () => {
            // This message SHOULD appear in your Console now
            console.log('Submit button clicked!'); 
            
            // 1. COLLECT ANSWERS
            const answers = {};
            // Find all radio buttons that are checked
            const radioButtons = document.querySelectorAll('input[type="radio"]:checked');
            
            radioButtons.forEach(radio => {
                // Get '1' from 'question_1'
                const questionId = radio.name.replace('question_', '');
                // The value is the option's ID
                answers[questionId] = radio.value;
            });

            // This should also appear in your Console
            console.log('Sending these answers:', answers); 

            // 2. SEND ANSWERS TO PHP
            // 2. SEND ANSWERS TO PHP
            fetch('api/submit_quiz.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                // Pass an object with the answers AND the total
                body: JSON.stringify({
                    answers: answers,
                    total: quizQuestions.length // This will now send '10'
                }) 
            })
            .then(response => response.json())
            .then(data => {
                // 'data' will be the score we get back from PHP
                console.log('Score from PHP:', data);
                
                // 3. DISPLAY THE SCORE
                displayScore(data);
            })
            .catch(error => {
                console.error('Error submitting quiz:', error);
                quizContainer.innerHTML += '<p>Error submitting quiz. Please try again.</p>';
            });
        });
    } else {
        // If this error shows, your HTML button ID is wrong
        console.error('Error: Submit button not found. Check HTML id="submit-btn".');
    }
}); // --- END OF DOMContentLoaded ---


// This function replaces your old displayQuestions function
function displayQuestions(questions) {
    const questionsList = document.getElementById('questions-list');
    questionsList.innerHTML = ''; // Clear loading text

    if (questions.length === 0) {
        questionsList.innerHTML = '<p>No questions found.</p>';
        return;
    }

    // Loop through each question
    questions.forEach((question, index) => {
        const questionElement = document.createElement('div');
        questionElement.className = 'question';

        let optionsHTML = '';

        // Loop through the 'options' array for this question
        question.options.forEach(option => {
            optionsHTML += `
                <label>
                    <input type="radio" name="question_${question.id}" value="${option.id}">
                    ${option.option_text}
                </label><br>
            `;
        });

        // Set the final HTML for the question
        questionElement.innerHTML = `
            <h3>Question ${index + 1}: ${question.question_text}</h3>
            ${optionsHTML}
            
            <p class="explanation" style="display: none; background: #eee; padding: 10px; border-radius: 5px;">
                <strong>Explanation:</strong> ${question.explanation}
            </p>
        `;
        
        questionsList.appendChild(questionElement);
    });
}
// This function replaces your old displayScore function
function displayScore(data) {
    const quizContainer = document.getElementById('quiz-container');
    const questionsList = document.getElementById('questions-list');
    
    // 1. Get the score and results data
    const userScore = data.score;
    const totalQuestions = data.total;
    const results = data.results; 

    // 2. Disable all radio buttons
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.disabled = true;
    });

    // 3. Loop through the results and apply highlighting
    for (const questionId in results) {
        // ... (all your existing highlighting code stays here) ...
        const result = results[questionId];
        const correctAnswerId = result.correct_answer;
        const userAnswerId = result.user_answer;

        // Find the label for the correct answer and make it green
        const correctLabel = document.querySelector(`input[value="${correctAnswerId}"]`);
        if (correctLabel) {
            correctLabel.parentElement.style.color = 'green';
            correctLabel.parentElement.style.fontWeight = 'bold';
        }

        // If the user answered and was wrong, make their answer red
        if (!result.is_correct && userAnswerId) {
            const wrongLabel = document.querySelector(`input[value="${userAnswerId}"]`);
            if (wrongLabel) {
                wrongLabel.parentElement.style.color = 'red';
                wrongLabel.parentElement.style.textDecoration = 'line-through';
            }
        }
    } // --- End of highlighting loop ---

    // 
    // --- THIS IS THE NEW LINE YOU NEED TO ADD ---
    //
    // 4. Show all the hidden explanations
    document.querySelectorAll('.explanation').forEach(exp => {
        exp.style.display = 'block';
    });
    //
    // --- END OF NEW LINE ---
    //

    // 5. Create the new score header
    const scoreHeader = document.createElement('div');
    scoreHeader.innerHTML = `
        <h1>Quiz Complete!</h1>
        <h2>Your Score: ${userScore} / ${totalQuestions}</h2>
        <p>${data.message}</p>
        <button onclick="location.reload()">Try Again</button>
    `;

    // 6. Add the score header to the top
    quizContainer.prepend(scoreHeader);
    
    // 7. Hide the original submit button
    document.getElementById('submit-btn').style.display = 'none';
}
