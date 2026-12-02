<?php
session_start();

/* ===== Admin Login Check ===== */
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* ===== DB Connection ===== */
$conn = new mysqli('localhost', 'root', '', 'online_quiz');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ===== Read currently selected subject (via GET) ===== */
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$subject_name = 'Select Subject';

/* ===== Handle Delete (before any HTML) ===== */
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_quest.php?subject_id=" . $subject_id);
    exit();
}

/* ===== If a subject is selected, fetch its name ===== */
if ($subject_id > 0) {
    $stmt = $conn->prepare("SELECT name FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $subject_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $subject_name = $row['name'];
    }
    $stmt->close();
}

/* ===== Handle Add Question (POST) ===== */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_question'])) {
    $post_subject_id = isset($_POST['subject_id']) ? (int)$_POST['subject_id'] : 0;

    // Require a selected subject
    if ($post_subject_id <= 0) {
        echo "<script>alert('Please select a subject first.'); window.location.href='manage_quest.php';</script>";
        exit();
    }

    $question = trim($_POST['question'] ?? '');
    $option1  = trim($_POST['option1'] ?? '');
    $option2  = trim($_POST['option2'] ?? '');
    $option3  = trim($_POST['option3'] ?? '');
    $option4  = trim($_POST['option4'] ?? '');
    $correct  = (int)($_POST['correct'] ?? 0);

    if ($question === '' || $option1 === '' || $option2 === '' || $option3 === '' || $option4 === '' || $correct < 1 || $correct > 4) {
        echo "<script>alert('Please fill all fields correctly.'); window.location.href='manage_quest.php?subject_id={$post_subject_id}';</script>";
        exit();
    }

    // Get subject name from subjects table
    $stmt = $conn->prepare("SELECT name FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $post_subject_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $subject_row = $res->fetch_assoc();
    $subject_name_for_insert = $subject_row ? $subject_row['name'] : '';
    $stmt->close();

    // Insert into questions
    $stmt = $conn->prepare("INSERT INTO questions (subject_id, subject_name, question, option1, option2, option3, option4, correct) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "issssssi",
        $post_subject_id,
        $subject_name_for_insert,
        $question,
        $option1,
        $option2,
        $option3,
        $option4,
        $correct
    );
    $stmt->execute();
    $stmt->close();

    header("Location: manage_quest.php?subject_id=" . $post_subject_id);
    exit();
}

/* ===== Fetch subjects for dropdown ===== */
$subjects = $conn->query("SELECT id, name FROM subjects ORDER BY name ASC");

/* ===== If a subject is selected, fetch its questions ===== */
$questions = null;
if ($subject_id > 0) {
    $stmt = $conn->prepare("SELECT id, question, option1, option2, option3, option4, correct FROM questions WHERE subject_id = ? ORDER BY id ASC");
    $stmt->bind_param("i", $subject_id);
    $stmt->execute();
    $questions = $stmt->get_result();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Manage Questions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('quest.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* centers vertically */
        }
        .container {
            width: 70%;              /* bigger width */
            max-width: 1300px;       /* larger max size */
            background: rgba(255,255,255,0.96);
            border-radius: 12px;
            box-shadow: 0 8px 22px rgba(0,0,0,0.18);
            padding: 24px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin-bottom: 16px;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 14px;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .title {
            text-align: center;
            font-size: 24px;
            color: #0b3d91;
            font-weight: 700;
            margin: 0 auto;
        }
        .subject-selector {
            margin: 8px 0 18px;
            display: flex;
            gap: 8px;
            align-items: center;
        }
        select, input[type="text"], input[type="number"], textarea, button {
            font-size: 14px;
        }
        select, input[type="text"], input[type="number"], textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .btn {
            padding: 10px 14px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            background: #198754;
            color: #fff;
            font-weight: 600;
        }
        .btn.secondary { background: #6c757d; }
        .btn.warning   { background: #ffc107; color: #222; }
        .btn.danger    { background: #dc3545; }
        .section-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }
        .section-card h3 {
            margin: 0 0 12px;
            color: #333;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }
        thead th {
            background: #f6f8fb;
            color: #333;
            font-weight: 700;
        }
        tbody tr:hover {
            background: #fafafa;
        }
        .actions a {
            text-decoration: none;
            margin-right: 8px;
            font-weight: 600;
        }
        .actions .edit { color: #0d6efd; }
        .actions .delete { color: #dc3545; }
        .muted { color: #666; }
        .spacer { height: 4px; }
        @media (max-width: 800px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="topbar">
        <a class="back-btn" href="dashboard.php">← Back to Dashboard</a>
        <h2 class="title">Manage Questions</h2>
        <div style="width:124px;"></div>
    </div>

    <form class="subject-selector" method="GET" action="manage_quest.php">
        <label for="select_subject" class="muted">Select Subject:</label>
        <select id="select_subject" name="subject_id" required>
            <option value="">— Choose —</option>
            <?php while ($s = $subjects->fetch_assoc()): ?>
                <option value="<?= (int)$s['id'] ?>" <?= $subject_id == (int)$s['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button class="btn secondary" type="submit">Go</button>
    </form>

    <?php if ($subject_id > 0): ?>
        <div class="section-card">
            <h3>Add New Question (Subject: <?= htmlspecialchars($subject_name) ?>)</h3>
            <form method="POST" action="manage_quest.php?subject_id=<?= $subject_id ?>">
                <input type="hidden" name="subject_id" value="<?= $subject_id ?>">

                <label>Question</label>
                <textarea name="question" rows="3" required></textarea>

                <div class="grid-2">
                    <div>
                        <label>Option 1</label>
                        <input type="text" name="option1" required>
                    </div>
                    <div>
                        <label>Option 2</label>
                        <input type="text" name="option2" required>
                    </div>
                    <div>
                        <label>Option 3</label>
                        <input type="text" name="option3" required>
                    </div>
                    <div>
                        <label>Option 4</label>
                        <input type="text" name="option4" required>
                    </div>
                </div>

                <div class="spacer"></div>
                <label>Correct Option (1-4)</label>
                <input type="number" name="correct" min="1" max="4" required>

                <div class="spacer"></div>
                <button class="btn" type="submit" name="add_question">Add Question</button>
            </form>
        </div>

        <div class="section-card">
            <h3>Questions List for “<?= htmlspecialchars($subject_name) ?>”</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">ID</th>
                        <th>Question</th>
                        <th style="width:12%;">Option 1</th>
                        <th style="width:12%;">Option 2</th>
                        <th style="width:12%;">Option 3</th>
                        <th style="width:12%;">Option 4</th>
                        <th style="width:80px;">Correct</th>
                        <th style="width:120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($questions && $questions->num_rows > 0): ?>
                    <?php while ($q = $questions->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$q['id'] ?></td>
                            <td><?= htmlspecialchars($q['question']) ?></td>
                            <td><?= htmlspecialchars($q['option1']) ?></td>
                            <td><?= htmlspecialchars($q['option2']) ?></td>
                            <td><?= htmlspecialchars($q['option3']) ?></td>
                            <td><?= htmlspecialchars($q['option4']) ?></td>
                            <td><?= (int)$q['correct'] ?></td>
                            <td class="actions">
                                <a class="edit" href="update_question.php?id=<?= (int)$q['id'] ?>">Edit</a>
                                <a class="delete" href="manage_quest.php?subject_id=<?= $subject_id ?>&delete=<?= (int)$q['id'] ?>" onclick="return confirm('Delete this question?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="muted">No questions found for this subject.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
