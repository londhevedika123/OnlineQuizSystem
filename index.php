<?php
session_start();

$isLoggedIn = isset($_SESSION['username']); 
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ONLINE QUIZ SYSTEM</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body.home {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    #bg-video {
      position: fixed;
      top: 0;
      left: 0;
      min-width: 100%;
      min-height: 100%;
      z-index: -1;
      object-fit: cover;
    }
    header {
      background-color: transparent;
      color: white;
      padding: 30px 20px;
      font-size: 23px;
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 100px;
      margin: 0;
      padding: 0;
      justify-content: center;
    }
    nav ul li a {
      color: #eff2f2;
      text-decoration: none;
      font-weight: bold;
      font-size: 25px;
    }
    main {
      padding: 80px 20px;
      color: white;
      z-index: 1;
      position: relative;
    }
    h1 {
      font-size: 48px;
      margin-bottom: 20px;
      color: #fff;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.6);
    }
    .message {
      background-color: rgba(0, 128, 0, 0.7);
      padding: 10px 15px;
      border-radius: 6px;
      display: inline-block;
      margin-bottom: 25px;
      font-weight: bold;
    }
    .buttons {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-block;
      padding: 20px 50px;
      font-size: 22px;
      color: white;
      background: rgba(0, 0, 0, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 12px;
      text-decoration: none;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(30px);
      transition: transform 0.2s ease, background 0.3s ease;
    }
    .btn:hover {
      background: rgba(0, 0, 0, 0.4);
      transform: scale(1.05);
    }
    .btn:active {
      transform: scale(0.95);
    }
  </style>
</head>
<body class="home">

  <video autoplay muted loop id="bg-video">
    <source src="mixkit-people-working-in-the-office-42617-hd-ready.mp4" type="video/mp4" />
    Your browser does not support the video tag.
  </video>

  <?php include 'header.php'; ?>

  <main>
    <h1>ONLINE QUIZ SYSTEM</h1>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'loggedout'): ?>
      <div class="message">✅ You have been logged out successfully.</div>
    <?php endif;
     ?>

    <div class="buttons">
      <a href="reg_log.php?action=register" class="btn">Register</a>
    </div>
  </main>
</body>
</html>
