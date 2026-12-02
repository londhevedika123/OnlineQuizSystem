<?php 
session_start();

// If not logged in, redirect
if (!isset($_SESSION['username'])) {
    header("Location: reg_log.php");
    exit();
}

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "online_quiz");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Get subject ID from POST
$subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;
$score = 0;
$total = 0;
$subject_name = 'Unknown';

if ($subject_id > 0) {
    // Fetch subject name
    $stmt_subject = $conn->prepare("SELECT name FROM subjects WHERE id = ?");
    $stmt_subject->bind_param("i", $subject_id);
    $stmt_subject->execute();
    $result_subject = $stmt_subject->get_result();
    if ($result_subject->num_rows > 0) {
        $row_subject = $result_subject->fetch_assoc();
        $subject_name = $row_subject['name'];
    }
    $stmt_subject->close();

    // Fetch correct answers
    $stmt_questions = $conn->prepare("SELECT id, correct FROM questions WHERE subject_id = ?");
    $stmt_questions->bind_param("i", $subject_id);
    $stmt_questions->execute();
    $result_questions = $stmt_questions->get_result();
    $correct_answers = [];
    $total = $result_questions->num_rows;

    while ($row = $result_questions->fetch_assoc()) {
        $correct_answers[$row['id']] = $row['correct'];
    }
    $stmt_questions->close();

    // Calculate score
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'answer_') === 0) {
            $question_id = intval(str_replace('answer_', '', $key));
            $user_answer = intval($value);
            if (isset($correct_answers[$question_id]) && $user_answer == $correct_answers[$question_id]) {
                $score++;
            }
        }
    }
}

// ✅ Save result to DB
if ($subject_id > 0 && $total > 0) {
    $username = $_SESSION['username'];
    $stmt_insert = $conn->prepare("INSERT INTO results (username, subject, score) VALUES (?, ?, ?)");
    $stmt_insert->bind_param("ssi", $username, $subject_name, $score);
    $stmt_insert->execute();
    $stmt_insert->close();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<style>
/* 🔹 Fullscreen Video Background */
#bg-video {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
}
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: transparent;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    flex-direction: column;
}
header {
    padding: 25px 0 !important;
    background: rgba(0, 0, 0, 0.6);
}
header nav ul li a {
    font-size: 24px !important;
    color: #f2ebebff !important;
}
header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: transparent;
    padding: 20px 0;
    text-align: center;
    z-index: 1000;
}
header a {
    color: #fff;
    text-decoration: none;
    margin: 0 20px;
    font-size: 1.3em;
    font-weight: bold;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
}
.result-box {
    background: rgba(186, 182, 182, 0.1);
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 0 30px rgba(9, 9, 9, 0.8);
    max-width: 900px;
    width: 95%;
    margin: 100px auto 40px auto;
    color: #080808ff;
}
.result-box h2 {
    font-size: 2.5em;
    color: #101010ff;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
    margin-bottom: 10px;
}
.result-box p {
    font-size: 2.5em;
    color: #0f0f0fff;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
}
.score {
    font-size: 2.8em;
    font-weight: bold;
    color: #00ff7f;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
    margin: 20px 0;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    color: #000;
}
th, td {
    padding: 12px;
    border: 1px solid #ddd;
    font-size: 1em;
    text-align: left;
}
th {
    background: #f4f4f4;
}
.back-btn, .show-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 14px 35px; /* bigger size */
    font-size: 1.2em;   /* larger text */
    font-weight: bold;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #151515ff, #353636ff); /* gradient */
    color: white;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    transition: all 0.3s ease;
    cursor: pointer;
}

.back-btn:hover, .show-btn:hover {
    background: linear-gradient(135deg, #151515ff, #353636ff ); /* hover gradient */
    transform: translateY(-2px); /* slight lift */
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

#answers-table {
    display: none;
}
</style>
</head>
<body>

<!-- 🔹 Background Video -->
<video autoplay muted loop id="bg-video">
    <source src="resvid.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
</video>

<header>
    <?php include 'header.php'; ?>
</header>

<div class="result-box">
    <h2><?php echo htmlspecialchars($subject_name); ?> Quiz Result</h2>
    <p>Hello, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>

    <?php if ($total > 0): ?>
        <p class="score">You scored <?php echo $score; ?> out of <?php echo $total; ?></p>

        <!-- ✅ Show Answers Button -->
        <button class="show-btn" onclick="document.getElementById('answers-table').style.display='block'; this.style.display='none';">
            Show Answers
        </button>

        <!-- ✅ Hidden table (appears when button clicked) -->
        <div id="answers-table">
            <h3 style="margin-top:20px;">Your Answers:</h3>
            <table>
                <tr>
                    <th>Question</th>
                    <th>Your Answer</th>
                    <th>Correct Answer</th>
                </tr>
                <?php 
                // fetch all questions with options
                $stmt_all = $conn->prepare("SELECT * FROM questions WHERE subject_id = ?");
                $stmt_all->bind_param("i", $subject_id);
                $stmt_all->execute();
                $res_all = $stmt_all->get_result();

                while ($q = $res_all->fetch_assoc()):
                    $qid = $q['id'];
                    $correct_option = $q['correct'];
                    $correct_text = $q['option'.$correct_option];

                    // what user answered
                    $user_ans = isset($_POST['answer_'.$qid]) ? intval($_POST['answer_'.$qid]) : null;
                    $user_text = $user_ans ? $q['option'.$user_ans] : 'Not answered';

                    // mark correct/wrong
                    $color = ($user_ans == $correct_option) ? "green" : "red";
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($q['question']); ?></td>
                    <td style="color:<?php echo $color; ?>">
                        <?php echo htmlspecialchars($user_text); ?>
                    </td>
                    <td style="color:green;">
                        <?php echo htmlspecialchars($correct_text); ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php $stmt_all->close(); ?>
            </table>
        </div>
    <?php else: ?>
        <p class="score">No quiz data found. Please try again.</p>
    <?php endif; ?>

    <a class="back-btn" href="subject.php">Take Another Quiz</a>
</div>

</body>
</html>
