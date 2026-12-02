<?php
session_start();

// If not logged in, redirect
if (!isset($_SESSION['username'])) {
    header("Location: reg_log.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>English Grammar Quiz</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('stud.jpg') no-repeat center center/cover;
            color: white;
            padding: 40px;
        }
        .quiz-container {
            background: rgba(60, 60, 60, 0.7);
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
        }
        h1 { text-align: center; margin-bottom: 30px; }
        .question { display: none; }
        .question.active { display: block; }
        p { font-size: 22px; font-weight: bold; }
        label { display: block; margin-bottom: 8px; cursor: pointer; font-size: 20px; }
        button {
            margin: 20px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #fd7662ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background-color: #fd7662ff; }
    </style>
</head>
<body>
<div class="quiz-container">
    <h1>English Grammar Quiz</h1>
    <!-- Send directly to result.php -->
    <form method="post" id="quizForm" action="result.php">
        <input type="hidden" name="subject" value="english">

        <div class="question active">
            <p>1. Which sentence is grammatically correct?</p>
            <label><input type="radio" name="q1" value="A"> She don’t like pizza.</label>
            <label><input type="radio" name="q1" value="B"> She doesn’t like pizza.</label>
            <label><input type="radio" name="q1" value="C"> She not likes pizza.</label>
            <label><input type="radio" name="q1" value="D"> She don’t likes pizza.</label>
        </div>

        <div class="question">
            <p>2. Identify the verb in this sentence: "The cat sleeps on the sofa."</p>
            <label><input type="radio" name="q2" value="A"> sleeps</label>
            <label><input type="radio" name="q2" value="B"> cat</label>
            <label><input type="radio" name="q2" value="C"> sofa</label>
            <label><input type="radio" name="q2" value="D"> the</label>
        </div>

        <div class="question">
            <p>3. Which is the correct plural form of "child"?</p>
            <label><input type="radio" name="q3" value="A"> childs</label>
            <label><input type="radio" name="q3" value="B"> childrens</label>
            <label><input type="radio" name="q3" value="C"> childs'</label>
            <label><input type="radio" name="q3" value="D"> children</label>
        </div>

        <div class="question">
            <p>4. Which of these is a preposition?</p>
            <label><input type="radio" name="q4" value="A"> run</label>
            <label><input type="radio" name="q4" value="B"> happy</label>
            <label><input type="radio" name="q4" value="C"> under</label>
            <label><input type="radio" name="q4" value="D"> quickly</label>
        </div>

        <div class="question">
            <p>5. What is the past tense of "go"?</p>
            <label><input type="radio" name="q5" value="A"> goes</label>
            <label><input type="radio" name="q5" value="B"> went</label>
            <label><input type="radio" name="q5" value="C"> gone</label>
            <label><input type="radio" name="q5" value="D"> go</label>
        </div>

        <div class="question">
            <p>6. Which is the correct article for "____ apple"?</p>
            <label><input type="radio" name="q6" value="A"> an</label>
            <label><input type="radio" name="q6" value="B"> a</label>
            <label><input type="radio" name="q6" value="C"> the</label>
            <label><input type="radio" name="q6" value="D"> no article</label>
        </div>

        <div class="question">
            <p>7. Choose the correct form: "I ____ watching a movie right now."</p>
            <label><input type="radio" name="q7" value="A"> am</label>
            <label><input type="radio" name="q7" value="B"> is</label>
            <label><input type="radio" name="q7" value="C"> are</label>
            <label><input type="radio" name="q7" value="D"> was</label>
        </div>

        <div class="question">
            <p>8. Which word is an adjective?</p>
            <label><input type="radio" name="q8" value="A"> run</label>
            <label><input type="radio" name="q8" value="B"> quickly</label>
            <label><input type="radio" name="q8" value="C"> sing</label>
            <label><input type="radio" name="q8" value="D"> beautiful</label>
        </div>

        <div class="question">
            <p>9. Which is the correct comparative form of "big"?</p>
            <label><input type="radio" name="q9" value="A"> biger</label>
            <label><input type="radio" name="q9" value="B"> bigger</label>
            <label><input type="radio" name="q9" value="C"> biggest</label>
            <label><input type="radio" name="q9" value="D"> more big</label>
        </div>

        <div class="question">
            <p>10. Which sentence is in the future tense?</p>
            <label><input type="radio" name="q10" value="A"> I will travel to London next week.</label>
            <label><input type="radio" name="q10" value="B"> I travel to London.</label>
            <label><input type="radio" name="q10" value="C"> I am travelling to London.</label>
            <label><input type="radio" name="q10" value="D"> I have travelled to London.</label>
        </div>

        <button type="button" id="nextBtn">Next</button>
    </form>
</div>

<script>
    let current = 0;
    const questions = document.querySelectorAll('.question');
    const nextBtn = document.getElementById('nextBtn');
    const form = document.getElementById('quizForm');

    nextBtn.addEventListener('click', () => {
        questions[current].classList.remove('active');
        current++;

        if (current < questions.length) {
            questions[current].classList.add('active');
            if (current === questions.length - 1) {
                nextBtn.textContent = 'Submit';
            }
        } else {
            form.submit();
        }
    });
</script>
</body>
</html>


