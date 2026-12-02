<?php
session_start();

// ===== Admin Login Check =====
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// ===== Database Connection =====
$conn = new mysqli("localhost", "root", "", "online_quiz");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== Delete Result =====
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM results WHERE id = $id");
    header("Location: admin_result.php");
    exit();
}

// ===== Fetch All Results =====
$result = $conn->query("SELECT * FROM results ORDER BY id DESC");
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Quiz Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('adr.jpg') no-repeat center center/cover;
            color: #fff;
            padding: 20px;
        }
        header {
    padding: 24px 0 !important;   /* increase height */
    background: rgba(0, 0, 0, 0.6); /* optional background if needed */
}

header nav ul li a {
    font-size: 25px !important;   /* make links bigger */
    color: #f7f0f0ff !important;    /* change font color (gold/yellow) */
}
        h2 { text-align: center;font-size: 29px !important; color: #f8f8fafc !important;   margin-bottom: 20px; }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: rgba(0,0,0,0.6);
        }
        th, td {
            padding: 12px;
            border: 1px solid #fff;
            text-align: center;
        }
        th { background: rgba(0,0,0,0.8); }
        a.delete {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
        a.delete:hover { text-decoration: underline; }
        .back-btn {
            display: inline-block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-btn:hover { background: #111; }
    </style>
</head>
<body>
    <h2>All User Quiz Results</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Subject</th>
            <th>Score</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['subject']) ?></td>
                <td><?= $row['score'] ?></td>
                <td><?= $row['date'] ?></td> 
                <td>
                    <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this result?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No results found.</td></tr>
        <?php endif; ?>
    </table>

    <div style="text-align:center;">
        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</body>
</html>
