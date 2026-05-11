<?php
require_once 'db_connect.php';
require_once 'security_utils.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => '');

/**
 * Helper to get JSON input
 */
function getJsonInput() {
    return json_decode(file_get_contents('php://input'), true);
}

// Basic session verification
function checkAdminPrivilege($conn, $privilegeRequest) {
    if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
        return false;
    }
    
    $stmt = $conn->prepare("SELECT privileges, username FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin) return false;
    if ($admin['username'] === 'admin') return true; // Primary admin always has access
    
    $privs = json_decode($admin['privileges'], true);
    return isset($privs[$privilegeRequest]) && $privs[$privilegeRequest] === true;
}

$action = $_GET['action'] ?? '';

try {
    if ($action === 'login') {
        // Handle admin login
        $data = getJsonInput();
        $username = sanitize_input($data['username'] ?? '');
        $password = $data['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $response['message'] = 'Username and password are required';
            echo json_encode($response);
            exit;
        }
        
        // Query admin from database
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && (password_verify($password, $admin['password']) || $admin['password'] === $password)) {
            // Set session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // Parse privileges
            $privileges = json_decode($admin['privileges'], true);
            
            $response['success'] = true;
            $response['message'] = 'Login successful';
            $response['csrf_token'] = generate_csrf_token(); // Send token on successful login
            $response['admin'] = [
                'id' => $admin['id'],
                'username' => $admin['username'],
                'name' => $admin['name'],
                'role' => $admin['role'],
                'avatar' => $admin['avatar'],
                'privileges' => $privileges
            ];
        } else {
            $response['message'] = 'Invalid username or password';
        }
        
    } elseif ($action === 'logout') {
        session_destroy();
        $response['success'] = true;
        $response['message'] = 'Logged out successfully';

    } else {
        // All other actions require admin login 
        if (!isset($_SESSION['admin_logged_in'])) {
            $response['message'] = 'Unauthenticated';
            echo json_encode($response);
            exit;
        }

        // Actions that change state require CSRF verification
        $stateChangingActions = [
            'mark_order_read', 'add_product', 'delete_product', 
            'update_order_status', 'delete_order', 'restore_order',
            'add_admin', 'delete_admin', 'update_admin_privileges'
        ];

        if (in_array($action, $stateChangingActions)) {
            $data = getJsonInput();
            $csrfToken = $data['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
            if (!verify_csrf_token($csrfToken)) {
                $response['message'] = 'Security error: Invalid CSRF token. Please refresh and try again.';
                echo json_encode($response);
                exit;
            }
        }

        if ($action === 'get_stats') {
            // Fetch System Stats
            $stmtUsers = $conn->query("SELECT COUNT(*) as count FROM users");
            $userCount = $stmtUsers->fetch(PDO::FETCH_ASSOC)['count'];
            
            $stmtOrders = $conn->query("SELECT COUNT(*) as count FROM orders");
            $orderCount = $stmtOrders->fetch(PDO::FETCH_ASSOC)['count'];
            
            $stmtRevenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'");
            $revenue = $stmtRevenue->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            
            $stmtFeedback = $conn->query("SELECT COUNT(*) as count FROM feedback");
            $feedbackCount = $stmtFeedback->fetch(PDO::FETCH_ASSOC)['count'];
            
            $response['success'] = true;
            $response['stats'] = [
                'users' => $userCount,
                'orders' => $orderCount,
                'revenue' => $revenue,
                'feedback' => $feedbackCount
            ];
            
        } elseif ($action === 'get_users') {
            $stmt = $conn->query("SELECT id, full_name, email, created_at FROM users ORDER BY created_at DESC");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $response['success'] = true;
            $response['users'] = $users;
            
        } elseif ($action === 'get_orders') {
            $stmt = $conn->query("SELECT * FROM orders WHERE is_deleted = 0 ORDER BY created_at DESC LIMIT 50");
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($orders as &$order) {
                $stmtItems = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $stmtItems->execute([$order['id']]);
                $order['items'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
            }
            
            $response['success'] = true;
            $response['orders'] = $orders;
            
        } elseif ($action === 'get_new_orders') {
            $stmt = $conn->query("SELECT * FROM orders WHERE admin_notified = 0 AND is_deleted = 0 ORDER BY created_at DESC");
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($orders as &$order) {
                $stmtItems = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $stmtItems->execute([$order['id']]);
                $order['items'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
            }
            
            $response['success'] = true;
            $response['orders'] = $orders;

        } elseif ($action === 'mark_order_read') {
            $data = getJsonInput();
            $orderId = intval($data['order_id'] ?? 0);
            
            $stmt = $conn->prepare("UPDATE orders SET admin_notified = 1 WHERE id = ?");
            if ($stmt->execute([$orderId])) {
                $response['success'] = true;
            } else {
                $response['message'] = 'Failed to mark as read';
            }
        } elseif ($action === 'get_feedback') {
            $stmt = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 50");
            $feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $response['success'] = true;
            $response['feedback'] = $feedback;
            
        } elseif ($action === 'get_menu') {
            $stmt = $conn->query("SELECT * FROM products");
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $products = array_map(function($p) {
                $p['id'] = intval($p['id']);
                $p['price'] = floatval($p['price']);
                return $p;
            }, $products);

            $response['success'] = true;
            $response['products'] = $products;
        } elseif ($action === 'add_product') {
            $data = getJsonInput();
            $name = sanitize_input($data['name'] ?? '');
            $price = floatval($data['price'] ?? 0);
            $description = sanitize_input($data['description'] ?? '');
            $image = sanitize_input($data['image'] ?? 'img/placeholder.jpg');
            $addedBy = sanitize_input($data['addedBy'] ?? 'System');
            
            if (empty($name) || $price <= 0) {
                $response['message'] = 'Valid product name and price are required';
            } else {
                $stmt = $conn->prepare("INSERT INTO products (name, description, price, image_url, added_by) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$name, $description, $price, $image, $addedBy])) {
                     $response['success'] = true;
                     $response['message'] = 'Product added successfully';
                } else {
                     $response['message'] = 'Failed to add product';
                }
            }

        } elseif ($action === 'delete_product') {
            $data = getJsonInput();
            $id = intval($data['id'] ?? 0);
            
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            if ($stmt->execute([$id])) {
                $response['success'] = true;
                 $response['message'] = 'Product deleted successfully';
            } else {
                 $response['message'] = 'Failed to delete product';
            }

        } elseif ($action === 'update_order_status') {
            $data = getJsonInput();
            $orderId = intval($data['order_id'] ?? 0);
            $status = sanitize_input($data['status'] ?? '');
            
            $allowed = ['pending', 'processing', 'completed', 'cancelled'];
            
            if (in_array($status, $allowed)) {
                $stmt = $conn->prepare("UPDATE orders SET order_status = ?, customer_notified = 0, admin_notified = 1 WHERE id = ?");
                if ($stmt->execute([$status, $orderId])) {
                    $response['success'] = true;
                    $response['message'] = 'Order status updated';
                } else {
                    $response['message'] = 'Failed to update status';
                }
            } else {
                $response['message'] = 'Invalid status';
            }

        } elseif ($action === 'delete_order') {
            $data = getJsonInput();
            $orderId = intval($data['order_id'] ?? 0);
            
            $stmt = $conn->prepare("UPDATE orders SET is_deleted = 1 WHERE id = ?");
            if ($stmt->execute([$orderId])) {
                $response['success'] = true;
                $response['message'] = 'Order moved to trash';
            } else {
                $response['message'] = 'Failed to delete order';
            }
        } elseif ($action === 'restore_order') {
            $data = getJsonInput();
            $orderId = intval($data['order_id'] ?? 0);
            
            $stmt = $conn->prepare("UPDATE orders SET is_deleted = 0 WHERE id = ?");
            if ($stmt->execute([$orderId])) {
                $response['success'] = true;
                $response['message'] = 'Order restored';
            } else {
                $response['message'] = 'Failed to restore order';
            }
        } elseif ($action === 'get_chart_data') {
            $stmtDaily = $conn->query("
                SELECT DATE(created_at) as date, SUM(total_amount) as amount 
                FROM orders 
                WHERE payment_status = 'paid' OR payment_status = 'completed'
                GROUP BY DATE(created_at) 
                ORDER BY date DESC 
                LIMIT 7
            ");
            $daily = $stmtDaily->fetchAll(PDO::FETCH_ASSOC);
            
            $stmtMonthly = $conn->query("
                SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as amount 
                FROM orders 
                WHERE payment_status = 'paid' OR payment_status = 'completed'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
                ORDER BY month DESC 
                LIMIT 6
            ");
            $monthly = $stmtMonthly->fetchAll(PDO::FETCH_ASSOC);

            $response['success'] = true;
            $response['daily'] = array_reverse($daily);
            $response['monthly'] = array_reverse($monthly);

        } elseif ($action === 'get_admins') {
            if (!checkAdminPrivilege($conn, 'systemControl')) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized - System Control required']);
                exit;
            }
            $stmt = $conn->query("SELECT id, username, name, role, privileges, created_at FROM admins");
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($admins as &$a) {
                $a['privileges'] = json_decode($a['privileges'], true);
            }
            $response['success'] = true;
            $response['admins'] = $admins;

        } elseif ($action === 'add_admin') {
            if (!checkAdminPrivilege($conn, 'systemControl')) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            $data = getJsonInput();
            $user = sanitize_input($data['username'] ?? '');
            $pass = $data['password'] ?? '';
            $name = sanitize_input($data['name'] ?? '');
            $role = sanitize_input($data['role'] ?? 'Manager');
            $privs = json_encode($data['privileges'] ?? []);
            
            if (empty($user) || empty($pass) || empty($name)) {
                $response['message'] = 'All fields are required';
            } elseif (!is_strong_password($pass)) {
                $response['message'] = 'Password is too weak. Must be 8+ chars with upper, lower and digit.';
            } else {
                $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
                $avatar = "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=random&color=fff&size=128";

                $stmt = $conn->prepare("INSERT INTO admins (username, password, name, role, privileges, avatar) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$user, $hashedPass, $name, $role, $privs, $avatar])) {
                    $response['success'] = true;
                    $response['message'] = 'Admin added successfully';
                } else {
                    $response['message'] = 'Failed to add admin';
                }
            }

        } elseif ($action === 'delete_admin') {
            if (!checkAdminPrivilege($conn, 'systemControl')) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            $data = getJsonInput();
            $id = intval($data['id'] ?? 0);
            
            $stmtCheck = $conn->prepare("SELECT username FROM admins WHERE id = ?");
            $stmtCheck->execute([$id]);
            $check = $stmtCheck->fetch(PDO::FETCH_ASSOC);
            
            if ($check && $check['username'] === 'admin') {
                $response['message'] = 'Cannot delete primary admin';
            } else {
                $stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
                if ($stmt->execute([$id])) {
                    $response['success'] = true;
                    $response['message'] = 'Admin deleted successfully';
                } else {
                    $response['message'] = 'Failed to delete admin';
                }
            }

        } elseif ($action === 'update_admin_privileges') {
            if (!checkAdminPrivilege($conn, 'systemControl')) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            $data = getJsonInput();
            $id = intval($data['id'] ?? 0);
            $privs = json_encode($data['privileges'] ?? []);

            $stmt = $conn->prepare("UPDATE admins SET privileges = ? WHERE id = ?");
            if ($stmt->execute([$privs, $id])) {
                $response['success'] = true;
                $response['message'] = 'Privileges updated successfully';
            } else {
                $response['message'] = 'Failed to update privileges';
            }
        }
    }
    
} catch (PDOException $e) {
    $response['message'] = 'Database connectivity issues. Please try again.';
}

echo json_encode($response);
?>
