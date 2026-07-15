<?php
// students.php
// Student Management System - CRUD REST API
// Methods handle: GET (all + single), POST (create), PUT (update), DELETE

header('Content-Type: application/json');
// Thunder Client / browser se testing ke liye CORS allow kar rahe hain
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db.php';

// preflight request ke liye (agar frontend se JS fetch use ho)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

// simple response helper function - taake har jagah same format use ho
function sendResponse($statusCode, $status, $message, $data = null) {
    http_response_code($statusCode);
    $response = [
        "status" => $status,
        "message" => $message
    ];
    if ($data !== null) {
        $response["data"] = $data;
    }
    echo json_encode($response);
    exit();
}

switch ($method) {

    case 'GET':
        getStudents($conn);
        break;

    case 'POST':
        createStudent($conn);
        break;

    case 'PUT':
        updateStudent($conn);
        break;

    case 'DELETE':
        deleteStudent($conn);
        break;

    default:
        sendResponse(405, false, "Method not allowed");
}


// ---------------- GET (all records + single record) ----------------
function getStudents($conn) {
    // agar id url mein diya hai to single record fetch karo
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);

        if ($id <= 0) {
            sendResponse(400, false, "Invalid ID provided");
        }

        $stmt = $conn->prepare("SELECT id, name, email, age, city, created_at FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            sendResponse(404, false, "Record not found");
        }

        $student = $result->fetch_assoc();
        $stmt->close();

        sendResponse(200, true, "Record fetched successfully", $student);

    } else {
        // sab records nikal rahe hain, latest pehle
        $result = $conn->query("SELECT id, name, email, age, city, created_at FROM users ORDER BY id DESC");

        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }

        sendResponse(200, true, "Records fetched successfully", $students);
    }
}


// ---------------- POST (create new record) ----------------
function createStudent($conn) {
    // raw body php://input se le rahe hain
    $input = json_decode(file_get_contents("php://input"), true);

    // basic validation - required fields check kar rahe hain
    if (
        empty($input['name']) ||
        empty($input['email']) ||
        empty($input['age']) ||
        empty($input['city'])
    ) {
        sendResponse(400, false, "Name, email, age and city are required fields");
    }

    $name  = trim($input['name']);
    $email = trim($input['email']);
    $age   = intval($input['age']);
    $city  = trim($input['city']);

    // email format check
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(400, false, "Invalid email format");
    }

    if ($age <= 0 || $age > 150) {
        sendResponse(400, false, "Invalid age value");
    }

    // email already exist to nahi karne dena duplicate
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        sendResponse(409, false, "A record with this email already exists");
    }
    $check->close();

    $stmt = $conn->prepare("INSERT INTO users (name, email, age, city) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $name, $email, $age, $city);

    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        $stmt->close();

        // newly created record wapis bhej rahe hain
        $result = $conn->query("SELECT id, name, email, age, city, created_at FROM users WHERE id = $newId");
        $data = $result->fetch_assoc();

        sendResponse(201, true, "Record created successfully", $data);
    } else {
        sendResponse(500, false, "Failed to create record: " . $conn->error);
    }
}


// ---------------- PUT (update existing record) ----------------
function updateStudent($conn) {
    if (!isset($_GET['id'])) {
        sendResponse(400, false, "ID parameter is required");
    }

    $id = intval($_GET['id']);
    if ($id <= 0) {
        sendResponse(400, false, "Invalid ID provided");
    }

    // pehle check karo record exist karta hai ya nahi
    $check = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        sendResponse(404, false, "Record not found");
    }
    $check->close();

    $input = json_decode(file_get_contents("php://input"), true);

    if (
        empty($input['name']) ||
        empty($input['email']) ||
        empty($input['age']) ||
        empty($input['city'])
    ) {
        sendResponse(400, false, "Name, email, age and city are required fields");
    }

    $name  = trim($input['name']);
    $email = trim($input['email']);
    $age   = intval($input['age']);
    $city  = trim($input['city']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(400, false, "Invalid email format");
    }

    if ($age <= 0 || $age > 150) {
        sendResponse(400, false, "Invalid age value");
    }

    // koi doosra record wahi email use na kar raha ho (current record ke ilawa)
    $emailCheck = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $emailCheck->bind_param("si", $email, $id);
    $emailCheck->execute();
    $emailCheck->store_result();

    if ($emailCheck->num_rows > 0) {
        sendResponse(409, false, "Another record with this email already exists");
    }
    $emailCheck->close();

    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, age = ?, city = ? WHERE id = ?");
    $stmt->bind_param("ssisi", $name, $email, $age, $city, $id);

    if ($stmt->execute()) {
        $stmt->close();

        $result = $conn->query("SELECT id, name, email, age, city, created_at FROM users WHERE id = $id");
        $data = $result->fetch_assoc();

        sendResponse(200, true, "Record updated successfully", $data);
    } else {
        sendResponse(500, false, "Failed to update record: " . $conn->error);
    }
}


// ---------------- DELETE (remove record) ----------------
function deleteStudent($conn) {
    if (!isset($_GET['id'])) {
        sendResponse(400, false, "ID parameter is required");
    }

    $id = intval($_GET['id']);
    if ($id <= 0) {
        sendResponse(400, false, "Invalid ID provided");
    }

    $check = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        sendResponse(404, false, "Record not found");
    }
    $check->close();

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        sendResponse(200, true, "Record deleted successfully");
    } else {
        sendResponse(500, false, "Failed to delete record: " . $conn->error);
    }
}

$conn->close();
