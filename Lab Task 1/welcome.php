<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("remember_user", "", time() - 3600, "/"); // Delete cookie
    header("Location: register.php");
    exit();
}

$currentUser = "";

if (isset($_SESSION['logged_in_user'])) {
    $currentUser = $_SESSION['logged_in_user'];
} elseif (isset($_COOKIE['remember_user'])) {
   
    $_SESSION['logged_in_user'] = $_COOKIE['remember_user'];
    $currentUser = $_COOKIE['remember_user'];
} else {
    
    header("Location: register.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #e9ecef; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; }
        .btn-logout { background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 20px; }
        .btn-logout:hover { background: #c82333; }
    </style>
</head>
<body>

<div class="card">
    <h1>Welcome, <?php echo htmlspecialchars($currentUser); ?>!</h1>
    <p>You have successfully logged in.</p>
    <a href="welcome.php?logout=true" class="btn-logout">Logout</a>
</div>

</body>
</html>