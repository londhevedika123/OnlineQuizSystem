<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to index with a logout message
header("Location: index.php?message=loggedout");
exit();
?>
<?php include 'header.php'; ?>
