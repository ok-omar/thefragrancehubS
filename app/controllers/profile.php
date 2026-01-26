<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/user/update.php';

requireLogin();

$error = '';
$success = '';
$currentUser = getUserById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username'] ?? '');
    
    if (empty($new_username)) {
        $error = 'Username cannot be empty';
    } elseif (strlen($new_username) < 3) {
        $error = 'Username must be at least 3 characters';
    } elseif (strlen($new_username) > 50) {
        $error = 'Username must be less than 50 characters';
    } else {
        $result = updateUsername($_SESSION['user_id'], $new_username);
        
        if ($result['success']) {
            $_SESSION['username'] = $new_username;
            $currentUser['username'] = $new_username;
            $success = 'Username updated successfully!';
        } else {
            $error = $result['error'] ?? 'Failed to update username';
        }
    }
}

require __DIR__ . '/../views/profile.view.php';
?>
