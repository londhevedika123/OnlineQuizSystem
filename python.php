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
    <title>Python Quiz</title>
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
    <h1>Python Quiz</h1>
    <form method="post" action="result.php" id="quizForm">
        <!-- Send subject name to result.php -->
        <input type="hidden" name="subject" value="python">

        <div class="question active">
            <p>1. Which keyword is used to define a function in Python?</p>
            <label><input type="radio" name="q1" value="A"> function</label>
            <label><input type="radio" name="q1" value="B"> def</label>
            <label><input type="radio" name="q1" value="C"> func</label>
            <label><input type="radio" name="q1" value="D"> define</label>
        </div>

        <div class="question">
            <p>2. What is the output of <code>print(2 ** 3)</code>?</p>
            <label><input type="radio" name="q2" value="A"> 8</label>
            <label><input type="radio" name="q2" value="B"> 6</label>
            <label><input type="radio" name="q2" value="C"> 9</label>
            <label><input type="radio" name="q2" value="D"> 5</label>
        </div>

        <div class="question">
            <p>3. Which data type is immutable in Python?</p>
            <label><input type="radio" name="q3" value="A"> list</label>
            <label><input type="radio" name="q3" value="B"> dict</label>
            <label><input type="radio" name="q3" value="C"> set</label>
            <label><input type="radio" name="q3" value="D"> tuple</label>
        </div>

        <div class="question">
            <p>4. What does <code>len("Python")</code> return?</p>
            <label><input type="radio" name="q4" value="A"> 5</label>
            <label><input type="radio" name="q4" value="B"> 8</label>
            <label><input type="radio" name="q4" value="C"> 6</label>
            <label><input type="radio" name="q4" value="D"> 7</label>
        </div>

        <div class="question">
            <p>5. Which symbol is used for comments in Python?</p>
            <label><input type="radio" name="q5" value="A"> //</label>
            <label><input type="radio" name="q5" value="B"> #</label>
            <label><input type="radio" name="q5" value="C"> /* */</label>
            <label><input type="radio" name="q5" value="D"> <!-- --></label>
        </div>

        <div class="question">
            <p>6. What is the correct file extension for Python files?</p>
            <label><input type="radio" name="q6" value="A"> .py</label>
            <label><input type="radio" name="q6" value="B"> .python</label>
            <label><input type="radio" name="q6" value="C"> .pt</label>
            <label><input type="radio" name="q6" value="D"> .pyt</label>
        </div>

        <div class="question">
            <p>7. Which built-in function is used to get input from a user?</p>
            <label><input type="radio" name="q7" value="A"> get()</label>
            <label><input type="radio" name="q7" value="B"> scan()</label>
            <label><input type="radio" name="q7" value="C"> input()</label>
            <label><input type="radio" name="q7" value="D"> read()</label>
        </div>

        <div class="question">
            <p>8. How do you start a for loop in Python?</p>
            <label><input type="radio" name="q8" value="A"> for(i=0; i&lt;5; i++)</label>
            <label><input type="radio" name="q8" value="B"> for x in range(5):</label>
            <label><input type="radio" name="q8" value="C"> foreach x in range(5)</label>
            <label><input type="radio" name="q8" value="D"> loop x in range(5)</label>
        </div>

        <div class="question">
            <p>9. Which of the following is a Python conditional statement?</p>
            <label><input type="radio" name="q9" value="A"> switch</label>
            <label><input type="radio" name="q9" value="B"> case</label>
            <label><input type="radio" name="q9" value="C"> choose</label>
            <label><input type="radio" name="q9" value="D"> if</label>
        </div>

        <div class="question">
            <p>10. Which function displays output in Python?</p>
            <label><input type="radio" name="q10" value="A"> print()</label>
            <label><input type="radio" name="q10" value="B"> echo()</label>
            <label><input type="radio" name="q10" value="C"> write()</label>
            <label><input type="radio" name="q10" value="D"> display()</label>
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

