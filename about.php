<?php
session_start();
$isLoggedIn = isset($_SESSION['username']); // same as homepage
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>About Quiz</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url('ab_im.jpg') no-repeat center center/cover;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: rgba(51, 51, 51, 0.9);
      padding: 10px 20px;
      font_
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 30px;
      margin: 0;
      padding: 0;
      justify-content: center;
    }
    nav ul li a {
      color: #2d2c2cff;
      text-decoration: none;
      font-weight: bold;
    }
    nav ul li a:hover {
      color: #0f0f0fff;
    }
    main {
      padding: 40px 20px;
      max-width: 800px;
      margin: 40px auto;
      background-color: rgba(208, 206, 206, 0.6);
      box-shadow: 0 0 10px rgba(0,0,0,1);
      border-radius: 8px;
    }
    h2 { color: #2e2e2eff; }
    ul { text-align: left;color:#0f0e0eff;font-size:22px; }
    p {
      font-size: 23px;
      line-height: 1.6;
      color: #0e0d0dff;
      font-weight: bold;
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

      <?php if ($isAdmin): ?>
        <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
        <li><a href="manage_questions.php">Manage Questions</a></li>
        <li><a href="view_users.php">View Users</a></li>
      <?php endif; ?>
      
    </ul>
  </nav>
</header>

<main>
  <h2>About the Quiz</h2>
  <p>Welcome to the Online Quiz System. Our quizzes are designed to help you test and improve your knowledge in various subjects:</p>

  <ul>
    <li>General Knowledge</li>
    <li>English Grammar</li>
    <li>Science</li>
    <li>Python Programming</li>
    <li>java</li>
  </ul>

  <p><strong>Rules:</strong></p>
  <ul>
    <li>Total questions: 10</li>
    <li>Total marks: 10</li>
    <li>All questions are multiple choice</li>
  </ul>

  <p>🎉 Good Luck! 🎉</p>
</main>

</body>
</html>
