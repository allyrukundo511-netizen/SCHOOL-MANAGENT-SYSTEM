<!-- <?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// If logged in, the rest of your homepage content goes here
echo "Welcome, you are logged in!";
?> -->
<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>