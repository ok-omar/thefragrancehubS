<?php
require_once __DIR__ ."/../models/DAO/user/read.php";

// Set session time to 40 minutes
ini_set('session.gc_maxlifetime', 3600);
session_set_cookie_params(3600);

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check for remember me cookie before session expiration check
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me']) && isset($_COOKIE['remember_user'])) {
    $user_id = $_COOKIE['remember_user'];
    $remember_token = $_COOKIE['remember_me'];
    
    $user = getUserById($user_id);
    
    // Verify the remember token
    if ($user && $user['remember_token'] && password_verify($remember_token, $user['remember_token'])) {
        // Regenerate session
        session_regenerate_id(true);
        $new_session_id = session_id();
        
        // Update session in database
        setNewUserSessionId($user['id'], $new_session_id);
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_isAdmin'] = (bool)($user['isAdmin'] ?? false);
        $_SESSION['LAST_ACTIVITY'] = time();
        
        // Set the NON_FRESH_SESS cookie
        setcookie('NON_FRESH_SESS', '1', 2147483647, "/");
    } else {
        // Invalid token, clear cookies
        setcookie('remember_me', '', time() - 3600, "/");
        setcookie('remember_user', '', time() - 3600, "/");
    }
}

// Manual last activity check, if last request is more than 40min, kill the session
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 3600)) {
    session_unset();
    session_destroy();
    // Clear the cookie since session expired
    setcookie('NON_FRESH_SESS', '', time() - 3600, '/');  
    
    // header("Location: ../../index.php?action=login");
    // exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

// Function to check if user is logged in
function isLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        $user = getUserById($_SESSION['user_id']);
        // Check if session matches database
        if (!$user || $user['session'] !== session_id()) {
            return false;
        }        
        $_SESSION['user_isAdmin'] = (bool)($user['isAdmin'] ?? false);
        return true;
    }
    return false;
}

// Function to send the user to the login page if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../../index.php?action=login");
        exit;
    }
}

function isAdmin() {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    
    $currentUser = getUserById($_SESSION['user_id']);
    if (!$currentUser) {
        return false;
    }
    
    return (bool)($currentUser['isAdmin'] ?? false);
}

// Function to check if user is admin and redirect if not
function requireAdmin() {
    requireLogin();
    
    $currentUser = getUserById($_SESSION['user_id']);
    if (!$currentUser || !$currentUser['isAdmin']) {
        header("Location: ../../index.php?action=charts");
        exit;
    }
    
    $_SESSION['user_isAdmin'] = (bool)$currentUser['isAdmin'];
    return $currentUser;
}
?>