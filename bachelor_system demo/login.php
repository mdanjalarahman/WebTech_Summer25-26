<?php
session_start();
header('Content-Type: application/json');
$json = file_get_contents('php://input');
$data = json_decode($json, true);

 $username = isset($data['username']) ? $data['username'] : '';
 $password = isset($data['password']) ? $data['password'] : '';

 $demoAccounts = [
    'admin' => ['password' => 'admin', 'role' => 'admin', 'redirect' => 'dashboard_admin.php'],
    'supervisor' => ['password' => 'supervisor', 'role' => 'supervisor', 'redirect' => 'dashboard_supervisor.php'],
    'resident' => ['password' => 'resident', 'role' => 'resident', 'redirect' => 'dashboard_resident.php']
];

if (isset($demoAccounts[$username]) && $demoAccounts[$username]['password'] === $password) {
    $demoAccount = $demoAccounts[$username];
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $demoAccount['role'];
    echo json_encode([
        "status" => "success",
        "redirectUrl" => $demoAccount['redirect'],
        "role" => $demoAccount['role']
    ]);
    exit;
}

include 'config.php';
$username = $conn->real_escape_string($username);
$password = $conn->real_escape_string($password);
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); 
    $db_password = $row['password'];

    if (md5($password) === $db_password) {
        loginSuccess($row);
    } elseif ($password === $db_password) {
        $newHash = md5($password);
        $updateSql = "UPDATE users SET password = '$newHash' WHERE id = " . $row['id'];
        $conn->query($updateSql);
        
        loginSuccess($row);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid Username or Password"]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Invalid Username or Password"]);
}

function loginSuccess($row) {
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    $redirectPage = "index.php"; 
    if ($row['role'] == 'admin') {
        $redirectPage = "dashboard_admin.php";
    } elseif ($row['role'] == 'supervisor') {
        $redirectPage = "dashboard_supervisor.php";
    } elseif ($row['role'] == 'resident') {
        $redirectPage = "dashboard_resident.php";
    }

    echo json_encode([
        "status" => "success",
        "redirectUrl" => $redirectPage,
        "role" => $row['role']
    ]);
}

$conn->close(); 
?>