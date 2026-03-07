<?php
require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../models/DAO/user/create.php';
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/user/update.php';
require_once __DIR__ . '/../models/DAO/user/delete.php';
require_once __DIR__ . '/common.php';

$tries = $_SESSION['login_tries'] ?? 0;

$error = '';
$success = '';
$form_data = [];

// Check for error messages from github auth
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'github_auth_failed':
            $error = 'GitHub authentication failed. Please try again or use regular login.';
            break;
        case 'google_auth_failed':
            $error = 'Google authentication failed. Please try again or use regular login.';
            break;
        case 'google_username_taken':
            $takenName = $_GET['username'] ?? '';
            $error = "The username '" . htmlspecialchars($takenName) . "' is already taken. If that's not you, try registering manually using your full email address instead.";
            break;
        default:
            $error = 'An error occurred. Please try again.';
            break;
    }
}

// Function to verify reCAPTCHA
function verifyCaptcha($response) {
    $secretKey = $_ENV['RECAPTCHA_SECRET'];
    $verifyURL = 'https://www.google.com/recaptcha/api/siteverify';
    
    $data = [
        'secret' => $secretKey,
        'response' => $response,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents($verifyURL, false, $context);
    
    if ($result === false) {
        return false;
    }
    
    $responseData = json_decode($result);
    return $responseData->success ?? false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember_me = isset($_POST['remember_me']);
        
        // Save form data to repopulate
        $form_data['username'] = $username;
        
        if (empty($username) || empty($password)) {
            $error = 'Please fill in all fields';
        } else {
            // Check if captcha is required (3 or more failed attempts)
            if ($tries >= 3) {
                $captchaResponse = $_POST['g-recaptcha-response'] ?? '';
                
                if (empty($captchaResponse)) {
                    $error = 'Please complete the reCAPTCHA verification';
                } elseif (!verifyCaptcha($captchaResponse)) {
                    $error = 'reCAPTCHA verification failed. Please try again.';
                    $tries += 1;
                    $_SESSION['login_tries'] = $tries;
                } else {
                    // Captcha verified, proceed with login
                    $user = getUserByUsername($username);
                    
                    if ($user && password_verify($password, $user['password_hash'])) {
                        // Successful login - reset tries
                        session_regenerate_id(true);
                        $new_session_id = session_id();
                        
                        setNewUserSessionId($user['id'], $new_session_id);
                        
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $username;
                        $_SESSION['user_isAdmin'] = (bool)($user['isAdmin'] ?? false);
                        $_SESSION['login_tries'] = 0;
                        
                        setcookie('NON_FRESH_SESS', '1', time() + 3600, "/");
                        
                        if ($remember_me) {
                            $remember_token = bin2hex(random_bytes(32));
                            setRememberToken($user['id'], $remember_token);
                            setcookie('remember_me', $remember_token, time() + (30 * 24 * 60 * 60), "/", "", false, true);
                            setcookie('remember_user', $user['id'], time() + (30 * 24 * 60 * 60), "/", "", false, true);
                        } else {
                            setcookie('remember_me', '', time() - 3600, "/");
                            setcookie('remember_user', '', time() - 3600, "/");
                        }
                        
                        header("Location: index.php?action=charts");
                        exit;
                    } else {
                        $error = "Invalid username or password";
                        $tries += 1;
                        $_SESSION['login_tries'] = $tries;
                    }
                }
            } else {
                // Less than 3 tries - no captcha required
                $user = getUserByUsername($username);
                
                if ($user && password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $new_session_id = session_id();
                    
                    setNewUserSessionId($user['id'], $new_session_id);
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $username;
                    $_SESSION['user_isAdmin'] = (bool)($user['isAdmin'] ?? false);
                    $_SESSION['login_tries'] = 0;

                    setcookie('NON_FRESH_SESS', '1', time() + 3600, "/");
                    
                    if ($remember_me) {
                        $remember_token = bin2hex(random_bytes(32));
                        setRememberToken($user['id'], $remember_token);
                        setcookie('remember_me', $remember_token, time() + (30 * 24 * 60 * 60), "/", "", false, true);
                        setcookie('remember_user', $user['id'], time() + (30 * 24 * 60 * 60), "/", "", false, true);
                    } else {
                        setcookie('remember_me', '', time() - 3600, "/");
                        setcookie('remember_user', '', time() - 3600, "/");
                    }
                    
                    header("Location: index.php?action=charts");
                    exit;
                } else {
                    $error = "Invalid username or password";
                    $tries += 1;
                    $_SESSION['login_tries'] = $tries;
                }
            }
        }
        
    } elseif ($action === 'register') {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $repeat_password = $_POST['repeat_password'] ?? '';
        $accept_tos = isset($_POST['accept_tos']);
        
        // Save form data to repopulate (without passwords)
        $form_data['username'] = $username;
        $form_data['email'] = $email;
        $form_data['accept_tos'] = $accept_tos;
        
        // Inputs Validation
        if (empty($username) || empty($email) || empty($password) || empty($repeat_password)) {
            $error = 'Please fill in all fields';
        } elseif ($password !== $repeat_password) {
            $error = 'Passwords do not match';
        } elseif (!$accept_tos) {
            $error = 'You must accept the Terms of Service';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } elseif (emailAlreadyExists($email)) {
            $error = 'Email already exists. Please login instead.';
        } elseif (usernameAlreadyExists($username)) {
            $error = 'Username already taken. Please choose a different one.';
        } else {
            $passwordErrors = validateStrongPassword($password);
            if (!empty($passwordErrors)) {
                $error = 'Password must contain ' . implode(', ', $passwordErrors);
            } elseif (emailAlreadyExists($email)) {
                $error = 'Email already exists. Please login instead.';
            } elseif (usernameAlreadyExists($username)) {
                $error = 'Username already taken. Please choose a different one.';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Regenerate session ID for security
                session_regenerate_id(true);
                $new_session_id = session_id();
                
                // Create user
                $user_id = createUser($username, $email, $hashed_password, $new_session_id, "email");
                
                if ($user_id) {
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['user_isAdmin'] = false;

                    // set the cookie to help handle the sesison expiration
                    setcookie('NON_FRESH_SESS', '1', time() + 3600, "/");

                    // Redirect to the charts page
                    header("Location: index.php?action=charts");
                    exit;
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }

    }
}

// Function to validate strong password
function validateStrongPassword($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = 'at least 8 characters';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'one uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'one lowercase letter';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'one number';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'one special character';
    }
    
    return $errors;
}

require __DIR__ . '/../views/auth.view.php';
?>