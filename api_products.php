<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

$response = array('success' => false, 'products' => []);

try {
    $stmt = $conn->query("SELECT * FROM products ORDER BY id ASC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Map database columns to frontend expectations if necessary
    // Frontend expects: id, name, description, price, image
    $mappedProducts = array_map(function($product) {
        return [
            'id' => intval($product['id']),
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => floatval($product['price']),
            'image' => $product['image_url'] // Map image_url to image
        ];
    }, $products);

    $response['success'] = true;
    $response['products'] = $mappedProducts;

} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>
