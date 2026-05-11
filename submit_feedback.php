<?php
require_once 'db_connect.php';
require_once 'security_utils.php';

header('Content-Type: application/json');

$response = array('success' => false, 'message' => '');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF Token
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        $response['message'] = 'Security error: Invalid CSRF token. Please refresh the page.';
        echo json_encode($response);
        exit;
    }

    $feedbackType = sanitize_input($_POST['feedback_type'] ?? 'good');
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : null;
    $comments = sanitize_input($_POST['comments'] ?? '');
    $contactPrefs = isset($_POST['contact_pref']) ? array_map('sanitize_input', $_POST['contact_pref']) : [];
    $contactPrefsStr = implode(',', $contactPrefs);
    
    // Validate inputs
    if (!in_array($feedbackType, ['good', 'bad'])) {
        $response['message'] = 'Invalid feedback type.';
    } elseif ($feedbackType === 'good' && ($rating < 1 || $rating > 5)) {
        $response['message'] = 'Please provide a valid rating between 1 and 5.';
    } elseif ($feedbackType === 'bad' && empty($comments)) {
        $response['message'] = 'Please provide details about the issue.';
    } elseif (strlen($comments) > 1000) {
        $response['message'] = 'Comments are too long (maximum 1000 characters).';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO feedback (feedback_type, rating, comments, contact_preference) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$feedbackType, $rating, $comments, $contactPrefsStr])) {
                $response['success'] = true;
                $response['message'] = 'Thank you for your feedback! We appreciate your input.';
            } else {
                $response['message'] = 'Failed to submit feedback. Please try again.';
            }
        } catch (PDOException $e) {
             $response['message'] = 'Database connectivity issues. Please try again later.';
             // error_log('Feedback DB Error: ' . $e->getMessage()); 
        }
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>
