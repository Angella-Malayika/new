<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/database.php';

if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array("message" => "Unauthorized access"));
    exit();
}

$database = new Database();
$db = $database->getConnection();

try {
    // Get total savings
    $query = "SELECT COALESCE(SUM(CASE WHEN transaction_type = 'deposit' THEN amount 
                                      WHEN transaction_type = 'withdrawal' THEN -amount 
                                      ELSE 0 END), 0) as total 
              FROM savings WHERE member_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_SESSION['user_id']]);
    $totalSavings = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get total loans
    $query = "SELECT COALESCE(SUM(amount), 0) as total 
              FROM loans WHERE member_id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$_SESSION['user_id']]);
    $totalLoans = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get active loans count
    $query = "SELECT COUNT(*) as count 
              FROM loans 
              WHERE member_id = ? AND status IN ('pending', 'approved')";
    $stmt = $db->prepare($query);
    $stmt->execute([$_SESSION['user_id']]);
    $activeLoans = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Get subscription status
    $query = "SELECT subscription_type, status, end_date 
              FROM subscriptions 
              WHERE member_id = ? 
              ORDER BY end_date DESC 
              LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->execute([$_SESSION['user_id']]);
    $subscription = $stmt->fetch(PDO::FETCH_ASSOC);

    $subscriptionStatus = $subscription ? 
        $subscription['subscription_type'] . ' (' . $subscription['status'] . ')' : 
        'No active subscription';

    echo json_encode(array(
        "totalSavings" => $totalSavings,
        "totalLoans" => $totalLoans,
        "activeLoans" => $activeLoans,
        "subscriptionStatus" => $subscriptionStatus
    ));

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(array("message" => "Error fetching dashboard stats: " . $e->getMessage()));
}