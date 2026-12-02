<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: url('lib.jpg') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Transparent header */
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

        /* Header links */
        header nav a {
            color: black;
            font-weight: bold;
            margin: 0 45px;
            text-decoration: none;
            font-size: 1.5em;
        }

        header nav a:hover {
            color: #444;
        }

        /* Page title */
        h1 {
            margin-top: 120px; /* Push below header */
            font-size: 3em;
            color: white;
            text-shadow: 2px 2px 5px black;
        }

        /* Dashboard menu list */
        .dashboard-links {
            list-style: none;
            padding: 0;
            margin-top: 50px;
            text-align: center;
        }

        .dashboard-links li {
            margin: 15px 0;
        }

        .dashboard-links a {
            text-decoration: none;
            color: black;
            background: rgba(248, 248, 248, 0.97);
            padding: 12px 25px;
            border-radius: 8px;
            display: inline-block;
            transition: 0.3s;
            font-size: 1.6em;
            font-weight: bold;
        }

        .dashboard-links a:hover {
            background: rgba(176, 175, 175, 0.8);
            color: #080808;
        }
    </style>
</head>
<body>
    <!-- Transparent Header -->
    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="admin_login.php">Admin Login</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <!-- Page Title -->
    <h1>Welcome, <?php echo $_SESSION['admin']; ?></h1>

    <!-- Dashboard Options -->
    <ul class="dashboard-links">
        <li><a href="manage_subject.php">Manage Subjects</a></li>
        <li><a href="manage_quest.php">Manage Questions</a></li>
        <li><a href="admin_result.php">View Results</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
