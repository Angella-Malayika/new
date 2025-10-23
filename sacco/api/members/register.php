<?php
header('Content-Type: application/json');
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if(!isset($data->first_name) || !isset($data->last_name) || !isset($data->email) || 
   !isset($data->phone_number) || !isset($data->id_number) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(array("message" => "Missing required fields"));
    exit();
}

// Check if email already exists
$query = "SELECT id FROM members WHERE email = ?";
$stmt = $db->prepare($query);
$stmt->execute([$data->email]);
if($stmt->rowCount() > 0) {
    http_response_code(400);
    echo json_encode(array("message" => "Email already registered"));
    exit();
}

// Check if ID number already exists
$query = "SELECT id FROM members WHERE id_number = ?";
$stmt = $db->prepare($query);
$stmt->execute([$data->id_number]);
if($stmt->rowCount() > 0) {
    http_response_code(400);
    echo json_encode(array("message" => "ID number already registered"));
    exit();
}

// Mulumba Angella
































// Hash password
$hashed_password = password_hash($data->password, PASSWORD_DEFAULT);

// Insert new member
$query = "INSERT INTO members (first_name, last_name, email, phone_number, id_number, password) 
          VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $db->prepare($query);

try {
    $stmt->execute([
        $data->first_name,
        $data->last_name,
        $data->email,
        $data->phone_number,
        $data->id_number,
        $hashed_password
    ]);

    echo json_encode(array(
        "message" => "Registration successful",
        "user_id" => $db->lastInsertId()
    ));
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("message" => "Registration failed: " . $e->getMessage()));
}