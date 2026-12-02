<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: reg_log.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'online_quiz');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if subject ID is in the URL
if (!isset($_GET['subject_id'])) {
    echo "No subject selected.";
    exit();
}

$subject_id = intval($_GET['subject_id']);

// Fetch subject name for display
$sub_sql = "SELECT name FROM subjects WHERE id = ?";
$stmt_sub = $conn->prepare($sub_sql);
$stmt_sub->bind_param("i", $subject_id);
$stmt_sub->execute();
$sub_result = $stmt_sub->get_result();
$subject = $sub_result->fetch_assoc();
$stmt_sub->close();

// Fetch questions for the selected subject
$q_sql = "SELECT * FROM questions WHERE subject_id = ?";
$stmt_q = $conn->prepare($q_sql);
$stmt_q->bind_param("i", $subject_id);
$stmt_q->execute();
$questions_result = $stmt_q->get_result();

$questions = [];
if ($questions_result->num_rows > 0) {
    $questions = $questions_result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "No questions found for this subject.";
    exit();
}
$stmt_q->close();

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($subject['name']); ?> Quiz</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('subb.jpg') no-repeat center center/cover;
            color: white;
            padding: 0;
        }
        header {
            width: 100%;
            background-color: rgba(60, 60, 60, 0.9);
            padding: 20px 0;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .quiz-container {
            background: rgba(60, 60, 60, 0.7);
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: 80px auto 40px; /* leave space for header */
        }
        h1 { text-align: center; margin-bottom: 30px; }
        .question { display: none; }
        .question.active { display: block; }
        p { font-size: 22px; font-weight: bold; }
        label { display: block; margin-bottom: 8px; cursor: pointer; font-size: 20px; }
        .btn {
            margin: 20px 10px 0 10px;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .next { background-color: #fd7662ff; color: white; }
        .back { background-color: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="quiz-container">
    <h1><?php echo htmlspecialchars($subject['name']); ?> Quiz</h1>
    <form method="post" action="result.php" id="quizForm">
        <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
        <?php $q_count = 1; ?>
        <?php foreach ($questions as $q): ?>
        <div class="question <?php if ($q_count === 1) echo 'active'; ?>">
            <p><?php echo $q_count; ?>. <?php echo htmlspecialchars($q['question']); ?></p>
            <input type="hidden" name="q<?php echo $q_count; ?>_id" value="<?php echo $q['id']; ?>">
            <label><input type="radio" name="answer_<?php echo $q['id']; ?>" value="1"> <?php echo htmlspecialchars($q['option1']); ?></label>
            <label><input type="radio" name="answer_<?php echo $q['id']; ?>" value="2"> <?php echo htmlspecialchars($q['option2']); ?></label>
            <label><input type="radio" name="answer_<?php echo $q['id']; ?>" value="3"> <?php echo htmlspecialchars($q['option3']); ?></label>
            <label><input type="radio" name="answer_<?php echo $q['id']; ?>" value="4"> <?php echo htmlspecialchars($q['option4']); ?></label>
        </div>
        <?php $q_count++; ?>
        <?php endforeach; ?>

        <div style="text-align:center;">
            <button type="button" id="backBtn" class="btn back" style="display:none;">← Back</button>
            <button type="button" id="nextBtn" class="btn next">Next →</button>
        </div>
    </form>
</div>

<script>
    let current = 0;
    const questions = document.querySelectorAll('.question');
    const nextBtn = document.getElementById('nextBtn');
    const backBtn = document.getElementById('backBtn');
    const form = document.getElementById('quizForm');

    nextBtn.addEventListener('click', () => {
        questions[current].classList.remove('active');
        current++;

        if (current < questions.length) {
            questions[current].classList.add('active');
            backBtn.style.display = "inline-block";
            if (current === questions.length - 1) {
                nextBtn.textContent = 'Submit';
            } else {
                nextBtn.textContent = 'Next →';
            }
        } else {
            form.submit();
        }
    });

    backBtn.addEventListener('click', () => {
        questions[current].classList.remove('active');
        current--;

        if (current >= 0) {
            questions[current].classList.add('active');
            nextBtn.textContent = (current === questions.length - 1) ? 'Submit' : 'Next →';
        }

        if (current === 0) {
            backBtn.style.display = "none";
        }
    });
</script>
</body>
</html>

