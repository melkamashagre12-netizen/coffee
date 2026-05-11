<?php
require_once 'db_connect.php';
require_once 'security_utils.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => '');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF Token (Skip for logout for ease of use, but better to keep for state changes)
    $action = $_POST['action'] ?? '';
    
    if ($action !== 'logout') {
        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!verify_csrf_token($csrfToken)) {
            $response['message'] = 'Security error: Invalid session. Please refresh the page.';
            echo json_encode($response);
            exit;
        }
    }

    if ($action === 'register') {
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $response['message'] = 'All fields are required.';
        } elseif (!is_valid_email($email)) {
            $response['message'] = 'Please enter a valid email address.';
        } elseif (!is_strong_password($password)) {
            $response['message'] = 'Password must be at least 8 characters long and include an uppercase letter, a lowercase letter, and a number.';
        } elseif ($password !== $confirmPassword) {
            $response['message'] = 'Passwords do not match.';
        } else {
            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $response['message'] = 'This email is already registered.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
                if ($stmt->execute([$name, $email, $passwordHash])) {
                    $response['success'] = true;
                    $response['message'] = 'Registration successful!';
                    
                    // Auto login after registration
                    $_SESSION['user_id'] = $conn->lastInsertId();
                    $_SESSION['user_name'] = $name;
                    $response['user'] = array('name' => $name, 'email' => $email);
                } else {
                    $response['message'] = 'Registration failed due to a system error. Please try again.';
                }
            }
        }
    } elseif ($action === 'login') {
        $email = sanitize_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $response['message'] = 'Email and password are required.';
        } else {
            $stmt = $conn->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    
                    $response['success'] = true;
                    $response['message'] = 'Welcome back!';
                    $response['user'] = array('name' => $user['full_name'], 'email' => $email);
                } else {
                    $response['message'] = 'The password you entered is incorrect.';
                }
            } else {
                $response['message'] = 'No account found with that email address.';
            }
        }
    } elseif ($action === 'logout') {
        session_destroy();
        $response['success'] = true;
        $response['message'] = 'You have been logged out.';
    }
}

echo json_encode($response);
?>
