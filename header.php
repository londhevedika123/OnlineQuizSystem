<?php
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
?>
<header style="background-color: transparent; padding: 10px 20px;">
  <nav>
    <ul style="list-style: none; display: flex; align-items: center; gap: 80px; margin: 0; padding: 0; justify-content: center; position: relative;">

      <li style="position: absolute; left: 0;">
        <button type="button" onclick="history.back()"
          style="padding: 5px 10px; font-size: 13px; cursor: pointer; border: none; border-radius: 4px; background: #ffffff; color: #333;">
          &#8592; Back
        </button>
      </li>

      <li><a href="index.php" style="color: #fcfdfdff; text-decoration: none; font-weight: bold; font-size: 1.1em;">Home</a></li>
      <li><a href="about.php" style="color: #f4f0f0ff; text-decoration: none; font-weight: bold; font-size: 1.1em;">About Us</a></li>
      <li><a href="reg_log.php?action=login" style="color: #fdf9f9ff; text-decoration: none; font-weight: bold; font-size: 1.1em;">Login</a></li>
      <li><a href="logout.php" style="color: #f1eeeeff; text-decoration: none; font-weight: bold; font-size: 1.1em;">Logout</a></li>

    </ul>
  </nav>
</header>
