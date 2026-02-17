<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/user/update.php';

requireLogin();

$error = '';
$success = '';
$activeTab = $_GET['tab'] ?? 'username';
$currentUser = getUserById($_SESSION['user_id']);
$isEmailUser = ($currentUser['origin'] ?? 'email') === 'email';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_action = $_POST['form_action'] ?? '';
    
    if ($form_action === 'update_username') {
        $activeTab = 'username';
        
        // Prevent OAuth users from updating username
        if (!$isEmailUser) {
            $error = 'Username cannot be updated for OAuth accounts';
        } else {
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
    } elseif ($form_action === 'update_password') {
        $activeTab = 'password';
        
        // Prevent OAuth users from updating password
        if (!$isEmailUser) {
            $error = 'Password cannot be updated for OAuth accounts';
        } else {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $repeat_password = $_POST['repeat_password'] ?? '';
            
            if (empty($current_password)) {
                $error = 'Current password is required';
            } elseif (empty($new_password)) {
                $error = 'New password is required';
            } elseif (strlen($new_password) < 6) {
                $error = 'New password must be at least 6 characters';
            } elseif ($new_password !== $repeat_password) {
                $error = 'New passwords do not match';
            } else {
                $result = updatePassword($_SESSION['user_id'], $current_password, $new_password);
                
                if ($result['success']) {
                    $success = 'Password updated successfully!';
                } else {
                    $error = $result['error'] ?? 'Failed to update password';
                }
            }
        }
    }
}

require __DIR__ . '/../views/profile.view.php';
?>
