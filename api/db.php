<?php
// db.php - database connection file
// Student Management System ke liye MySQL connection

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "student_management";

// mysqli se connection bana rahe hain
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// agar connection fail ho jaye to error return kar do aur script yahin rok do
if ($conn->connect_error) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]);
    exit();
}

// UTF-8 set kar rahe hain taake urdu/english dono type ka data sahi save ho
$conn->set_charset("utf8mb4");
?>
