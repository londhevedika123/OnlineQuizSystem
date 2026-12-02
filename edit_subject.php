<?php
session_start();

// Redirect if not admin
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'online_quiz');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);  // subject ID
$result = $conn->query("SELECT * FROM subjects WHERE id=$id");
$subject = $result->fetch_assoc();

// Update subject
if (isset($_POST['update_subject'])) {
    $name = trim($_POST['name']);
    $conn->query("UPDATE subjects SET name='$name' WHERE id=$id");
    header("Location: manage_subject.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Subject</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('sub.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 10px 15px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        h2 {
            margin-top: 80px;
            font-size: 28px;
            text-align: center;
            color: #222;
        }
        .form-box {
            margin-top: 30px;
            background: white;
            padding: 25px 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
            text-align: center;
            width: 350px;
        }
        input[type="text"] {
            padding: 10px;
            margin: 15px 0;
            width: 90%;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }
        button {
            padding: 10px 20px;
            border: none;
            background: #28a745;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <a href="manage_subject.php" class="back-btn">⬅ Back to Dashboard</a>
    <h2>Edit Subject</h2>

    <div class="form-box">
        <form method="POST">
            <input type="text" name="name" value="<?php echo htmlspecialchars($subject['name']); ?>" required>
            <br>
            <button type="submit" name="update_subject">Update</button>
        </form>
    </div>
</body>
</html>
