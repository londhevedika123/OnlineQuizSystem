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
    <title>General Knowledge Quiz</title>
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
        label { display: block; margin-bottom: 8px; cursor: pointer;font-size: 20px; }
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
        button:hover { background-color:  #fd7662ff; }
    </style>
</head>
<body>
<div class="quiz-container">
    <h1>General Knowledge Quiz</h1>
    <form method="post" action="result.php" id="quizForm">
        <!-- This is what sends the subject name to result.php -->
        <input type="hidden" name="subject" value="general">

        <div class="question active">
            <p>1. What is the capital of India?</p>
            <label><input type="radio" name="q1" value="A"> Mumbai</label>
            <label><input type="radio" name="q1" value="B"> Kolkata</label>
            <label><input type="radio" name="q1" value="C"> New Delhi</label>
            <label><input type="radio" name="q1" value="D"> Chennai</label>
        </div>

        <div class="question">
            <p>2. Which is the largest ocean in the world?</p>
            <label><input type="radio" name="q2" value="A"> Atlantic Ocean</label>
            <label><input type="radio" name="q2" value="B"> Pacific Ocean</label>
            <label><input type="radio" name="q2" value="C"> Indian Ocean</label>
            <label><input type="radio" name="q2" value="D"> Arctic Ocean</label>
        </div>

        <div class="question">
            <p>3. What is the highest mountain in the world?</p>
            <label><input type="radio" name="q3" value="A"> Mount Everest</label>
            <label><input type="radio" name="q3" value="B"> K2</label>
            <label><input type="radio" name="q3" value="C"> Kangchenjunga</label>
            <label><input type="radio" name="q3" value="D"> Lhotse</label>
        </div>

        <div class="question">
            <p>4. What is the currency of India?</p>
            <label><input type="radio" name="q4" value="A"> Dollar</label>
            <label><input type="radio" name="q4" value="B"> Pound</label>
            <label><input type="radio" name="q4" value="C"> Yen</label>
            <label><input type="radio" name="q4" value="D"> Rupee</label>
        </div>

        <div class="question">
            <p>5. Who is known as the "Father of the Nation" in India?</p>
            <label><input type="radio" name="q5" value="A"> Jawaharlal Nehru</label>
            <label><input type="radio" name="q5" value="B"> Mahatma Gandhi</label>
            <label><input type="radio" name="q5" value="C"> Sardar Patel</label>
            <label><input type="radio" name="q5" value="D"> B. R. Ambedkar</label>
        </div>

        <div class="question">
            <p>6. In which year did India gain independence?</p>
            <label><input type="radio" name="q6" value="A"> 1947</label>
            <label><input type="radio" name="q6" value="B"> 1950</label>
            <label><input type="radio" name="q6" value="C"> 1945</label>
            <label><input type="radio" name="q6" value="D"> 1960</label>
        </div>

        <div class="question">
            <p>7. Which organization is known as the "World Body"?</p>
            <label><input type="radio" name="q7" value="A"> NATO</label>
            <label><input type="radio" name="q7" value="B"> WHO</label>
            <label><input type="radio" name="q7" value="C"> United Nations</label>
            <label><input type="radio" name="q7" value="D"> IMF</label>
        </div>

        <div class="question">
            <p>8. Which is the largest country in the world by area?</p>
            <label><input type="radio" name="q8" value="A"> Canada</label>
            <label><input type="radio" name="q8" value="B"> Russia</label>
            <label><input type="radio" name="q8" value="C"> China</label>
            <label><input type="radio" name="q8" value="D"> USA</label>
        </div>

        <div class="question">
            <p>9. How many continents are there in the world?</p>
            <label><input type="radio" name="q9" value="A"> 5</label>
            <label><input type="radio" name="q9" value="B"> 6</label>
            <label><input type="radio" name="q9" value="C"> 8</label>
            <label><input type="radio" name="q9" value="D"> 7</label>
        </div>

        <div class="question">
            <p>10. Which monument is located in Agra, India?</p>
            <label><input type="radio" name="q10" value="A"> Taj Mahal</label>
            <label><input type="radio" name="q10" value="B"> Qutub Minar</label>
            <label><input type="radio" name="q10" value="C"> Red Fort</label>
            <label><input type="radio" name="q10" value="D"> India Gate</label>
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
