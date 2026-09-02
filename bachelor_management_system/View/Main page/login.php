<?php
session_start();
include '../../Model/config.php';
header('Content-Type: application/json');
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$username = isset($data['username']) ? $conn->real_escape_string($data['username']) : '';
$password = isset($data['password']) ? $conn->real_escape_string($data['password']) : '';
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
        $redirectPage = "../Dashboards/dashboard_admin.php";
    } elseif ($row['role'] == 'supervisor') {
        $redirectPage = "../Dashboards/dashboard_supervisor.php";
    } elseif ($row['role'] == 'resident') {
        $redirectPage = "../Dashboards/dashboard_resident.php";
    }

    echo json_encode([
        "status" => "success",
        "redirectUrl" => $redirectPage,
        "role" => $row['role']
    ]);
}

$conn->close(); 
?>