<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => '');

// Check if user is logged in (optional, based on requirement. If guest checkout allow, skip this)
// if (!isset($_SESSION['user_id'])) {
//     echo json_encode(['success' => false, 'message' => 'Please login to place an order.']);
//     exit;
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Decode JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        // Fallback for form data if not JSON
        $input = $_POST;
    }
    
    // Extract data
    $customerName = $input['name'] ?? '';
    $customerPhone = $input['phone'] ?? '';
    $region = $input['region'] ?? '';
    $zone = $input['zone'] ?? '';
    $woreda = $input['woreda'] ?? '';
    $address = $input['address'] ?? '';
    $paymentMethod = $input['payment_method'] ?? '';
    $deliveryTime = $input['delivery_time'] ?? 'ASAP';
    $cart = $input['cart'] ?? [];
    
    // Construct full delivery address
    $fullAddress = "$region, $zone, $woreda, $address";
    
    // Simple Validation
    if (empty($customerName) || empty($customerPhone) || empty($fullAddress) || empty($cart)) {
        $response['message'] = 'Missing required order fields.';
    } else {
        try {
            $conn->beginTransaction();
            
            // Calculate total
            $totalAmount = 0;
            foreach ($cart as $item) {
                // Here you should strictly verify price from DB, but for now we trust client or logic
                // Ideally: query DB for price
                $totalAmount += $item['price'] * $item['quantity'];
            }
            
            // Insert Order
            $userId = $_SESSION['user_id'] ?? null; // NULL if guest
            $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_phone, delivery_address, total_amount, payment_method, delivery_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $customerName, $customerPhone, $fullAddress, $totalAmount, $paymentMethod, $deliveryTime]);
            $orderId = $conn->lastInsertId();
            
            // Insert Order Items
            $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_name, quantity, price_per_unit, subtotal) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($cart as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $stmtItem->execute([$orderId, $item['name'], $item['quantity'], $item['price'], $subtotal]);
            }
            
            $conn->commit();
            
            $response['success'] = true;
            $response['message'] = 'Order placed successfully!';
            $response['order_id'] = $orderId;
            $response['total_amount'] = $totalAmount;
            
        } catch (Exception $e) {
            $conn->rollBack();
            $response['message'] = 'Order failed: ' . $e->getMessage();
        }
    }
}

echo json_encode($response);
?>
