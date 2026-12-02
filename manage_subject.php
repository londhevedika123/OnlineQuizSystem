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

// Add Subject
if (isset($_POST['add_subject'])) {
    $name = trim($_POST['name']);  // ✅ updated column
    $sql = "INSERT INTO subjects (name) VALUES ('$name')";
    $conn->query($sql);
    header("Location: manage_subject.php"); // ✅ redirect back here, not edit page
    exit();
}

// Delete Subject
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM subjects WHERE id=$id");
    header("Location: manage_subject.php"); // ✅ stay on manage page after delete
    exit();
}

// Fetch subjects
$result = $conn->query("SELECT * FROM subjects");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Subjects</title>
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
            text-align: center;
            color: #333;
        }
        table {
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.3);
        }
        table th, table td {
            padding: 12px 20px;
            border: 1px solid #ddd;
            text-align: center;
        }
        table th {
            background: #f4f4f4;
        }
        .form-box {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.3);
            text-align: center;
        }
        input[type="text"] {
            padding: 8px;
            margin: 10px;
            width: 200px;
        }
        button {
            padding: 8px 15px;
            border: none;
            background: #28a745;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .action-links a {
            margin: 0 5px;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
        }
        .edit-btn {
            background: #3e22acff;
        }
        .delete-btn {
            background: #dc3545;
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    <h2>Manage Subjects</h2>

    <div class="form-box">
        <form method="POST">
            <input type="text" name="name" placeholder="Enter Subject Name" required>
            <button type="submit" name="add_subject">Add Subject</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>  <!-- ✅ updated -->
            <td class="action-links">
                <!-- ✅ fixed file name here -->
                <a href="edit_subject.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                <a href="manage_subject.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this subject?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
