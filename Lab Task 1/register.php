<?php
session_start();
require_once 'db/db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $user = htmlspecialchars(strip_tags(trim($_POST['username'])));
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];
    $address = htmlspecialchars(strip_tags(trim($_POST['address'])));
    $remember = isset($_POST['remember_me']) ? true : false;

 
    if (empty($user) || empty($pass) || empty($address)) {
        $message = "All text fields are required.";
    } elseif ($pass !== $confirm_pass) {
        $message = "Passwords do not match!";
    } elseif (!isset($_FILES['nid_document']) || $_FILES['nid_document']['error'] !== UPLOAD_ERR_OK) {
        $message = "Please upload a valid NID document.";
    } else {
       
        $uploadDir = 'uploads/';
        $fileExtension = pathinfo($_FILES['nid_document']['name'], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid('nid_', true) . '.' . $fileExtension;
        $targetFilePath = $uploadDir . $uniqueFileName;

        $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
        
        if (!in_array(strtolower($fileExtension), $allowedTypes)) {
            $message = "Invalid file type. Only JPG, PNG, and PDF are allowed.";
        } else {
            if (move_uploaded_file($_FILES['nid_document']['tmp_name'], $targetFilePath)) {
                
               
                $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO users (username, password, address, nid_file_path) VALUES (:username, :password, :address, :nid_path)");
                    $stmt->execute([
                        ':username' => $user,
                        ':password' => $hashed_password,
                        ':address' => $address,
                        ':nid_path' => $targetFilePath
                    ]);

                    $_SESSION['logged_in_user'] = $user;

                    if ($remember) {
                       
                        setcookie("remember_user", $user, time() + (86400 * 30), "/"); 
                    }

                    header("Location: welcome.php");
                    exit();

                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = "Username already exists. Please choose another.";
                    } else {
                        $message = "Database error: " . $e->getMessage();
                    }
                }
            } else {
                $message = "Error uploading file.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin: auto; }
        input[type="text"], input[type="password"], textarea, input[type="file"] { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        .btn { width: 100%; background: #28a745; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #218838; }
        .error { color: red; margin-bottom: 15px; text-align: center;}
    </style>
</head>
<body>

<div class="container">
    <h2>Registration Form</h2>
    
    <?php if(!empty($message)): ?>
        <div class="error"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST" enctype="multipart/form-data">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <label>Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <label>NID Document (JPG, PNG, PDF):</label>
        <input type="file" name="nid_document" accept=".jpg,.jpeg,.png,.pdf" required>

        <div style="margin: 10px 0;">
            <input type="checkbox" name="remember_me" id="remember">
            <label for="remember">Remember Me (30 Days)</label>
        </div>

        <button type="submit" class="btn">Register</button>
    </form>
</div>

</body>
</html>