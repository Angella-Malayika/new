<?php
header('Content-Type: application/json');
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(array("message" => "Missing email or password"));
    exit();
}

$query = "SELECT * FROM members WHERE email = ?";
$stmt = $db->prepare($query);
$stmt->execute([$data->email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($data->password, $user['password'])) {
    session_start();
    $_SESSION['user_id'] = $user['member_id'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['email'] = $user['email'];

    echo json_encode(array(
        "message" => "Login successful",
        "user_id" => $user['member_id'],
        "first_name" => $user['first_name']
    ));
} else {
    http_response_code(401);
    echo json_encode(array("message" => "Invalid email or password"));
}