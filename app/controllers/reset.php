<?php
// DAO (connection.php + dotenv already loaded by index.php before this file is required)
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/user/update.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = '';
$success = '';
$email = '';
$token = null;
$show_new_password_form = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['token'])) {
        // User submitted the new-password form
        $token = $_POST['token'];
        $password = $_POST['password'] ?? '';
        $repeat_password = $_POST['repeat_password'] ?? '';

        $user = getUserByResetToken($token);

        if (!$user || strtotime($user['reset_token_expiration']) < time()) {
            $error = 'This reset link is invalid or has expired. Please request a new one.';
        } elseif (empty($password) || empty($repeat_password)) {
            $error = 'Please fill in both password fields.';
            $show_new_password_form = true;
        } elseif ($password !== $repeat_password) {
            $error = 'Passwords do not match.';
            $show_new_password_form = true;
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
            $show_new_password_form = true;
        } else {
            updatePasswordByResetToken($token, password_hash($password, PASSWORD_DEFAULT));
            clearAuthStateAfterPasswordReset();
            $success = 'Your password has been reset successfully. You can now log in.';
        }

    } else {
        // user submitted the email form
        $email = trim($_POST['email'] ?? '');

        if (empty($email) || !filter_var($email, filter: FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            if (emailAlreadyExists($email)) {
                $reset_token = bin2hex(random_bytes(32));
                $expiration  = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                setResetToken($email, $reset_token, $expiration);

                $resetLink = $_ENV['APP_URL'] . '/index.php?action=reset&token=' . urlencode($reset_token);

                $message = "
                    <p>You requested a password reset for your account.</p>
                    <p>Click the link below to reset your password. This link is valid for 30 minutes:</p>
                    <p><a href=\"{$resetLink}\">{$resetLink}</a></p>
                    <p>If you did not request this, you can safely ignore this email.</p>
                ";
                sendMail($email, $message);
            }
            // Always show success to avoid revealing whether the email exists
            $success = 'The reset link has been sent to your email. Please check your inbox.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $token = $_GET['token'] ?? null;

    if ($token !== null) {
        $user = getUserByResetToken($token);

        if (!$user || strtotime($user['reset_token_expiration']) < time()) {
            $error = 'This reset link is invalid or has expired. Please request a new one.';
        } else {
            $show_new_password_form = true;
        }
    }
}

function sendMail($email, $message) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['MAILER_EMAIL'];
        $mail->Password   = $_ENV['MAILER_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $_ENV['MAILER_PORT'];

        $mail->setFrom($_ENV['MAILER_EMAIL'], 'TheFragranceHub');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = '[TheFragranceHub] Reset Password';
        $mail->Body    = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function clearAuthStateAfterPasswordReset() {
    setcookie('remember_me', '', time() - 3600, '/');
    setcookie('remember_user', '', time() - 3600, '/');
    setcookie('NON_FRESH_SESS', '', time() - 3600, '/');

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = [];

    session_destroy();
}

require __DIR__ . '/../views/reset.view.php';
?>