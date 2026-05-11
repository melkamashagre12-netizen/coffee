<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

$response = array('success' => false, 'orders' => []);

// Setup guest logic or real login check. 
// For now, if we want to show 'my orders' we generally need a user_id from session.
// But the generic checkout allows guests. 
// If session user exists, we fetch their orders.
// Or we could implement a "track order by phone" feature, but let's stick to session for "History".

if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $conn->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response['success'] = true;
        // Transform to match frontend expectations if needed
        $response['orders'] = array_map(function($order) {
            return [
                'id' => $order['id'], // Transaction ID often mapped to this or custom string
                'transactionId' => 'TRX-' . $order['id'], // Generating a display TRX ID
                'orderNumber' => 'HAB-' . $order['id'],
                'amount' => floatval($order['total_amount']),
                'method' => $order['payment_method'],
                'status' => $order['order_status'],
                'date' => $order['created_at']
            ];
        }, $orders);

    } catch (PDOException $e) {
        $response['message'] = 'Database error';
    }
} else {
    $response['message'] = 'User not logged in';
}

echo json_encode($response);
?>
