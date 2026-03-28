<?php
require_once __DIR__ . '/../../connection.php';

function setNewUserSessionId($id, $new_session_id){
    global $pdo;
    
    $stmt = $pdo->prepare("UPDATE users SET session = :new_session_id WHERE id = :id");
    $stmt->execute([
        ":new_session_id" => $new_session_id,
        ":id" => $id
    ]);
    
    return $stmt->rowCount() > 0;
}

function setRememberToken($user_id, $token) {
    global $pdo;
    
    $stmt = $pdo->prepare("UPDATE users SET remember_token = :token WHERE id = :user_id");
    $stmt->execute([
        ":token" => $token,
        ":user_id" => $user_id
    ]);
    
    return $stmt->rowCount() > 0;
}

function clearRememberToken($user_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = :user_id");
    $stmt->execute([":user_id" => $user_id]);
    
    return $stmt->rowCount() > 0;
}

function updateUsername($user_id, $new_username) {
    global $pdo;
    
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username AND id != :user_id");
    $stmt->execute([
        ":username" => $new_username,
        ":user_id" => $user_id
    ]);
    
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'Username already exists'];
    }
    
    // Update username
    $stmt = $pdo->prepare("UPDATE users SET username = :username WHERE id = :user_id");
    $stmt->execute([
        ":username" => $new_username,
        ":user_id" => $user_id
    ]);
    
    if ($stmt->rowCount() > 0) {
        return ['success' => true];
    }
    
    return ['success' => false, 'error' => 'Failed to update username'];
}

function updatePassword($user_id, $current_password, $new_password) {
    global $pdo;
    
    // Get current password hash
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = :user_id");
    $stmt->execute([":user_id" => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        return ['success' => false, 'error' => 'User not found'];
    }
    
    // Verify current password
    if (!password_verify($current_password, $user['password_hash'])) {
        return ['success' => false, 'error' => 'Current password is incorrect'];
    }
    
    // Hash new password and update
    $hashed_passsword = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password_hash = :password WHERE id = :user_id");
    $stmt->execute([
        ":password" => $hashed_passsword,
        ":user_id" => $user_id
    ]);
    
    if ($stmt->rowCount() > 0) {
        return ['success' => true];
    }
    
    return ['success' => false, 'error' => 'Failed to update password'];
}

function setResetToken($email, $reset_token, $expiration_date) {
    global $pdo;

    $stmt = $pdo->prepare("UPDATE users SET reset_token = :reset_token, reset_token_expiration = :expiration_date WHERE email = :email");
    $stmt->execute([
        ":reset_token"   => $reset_token,
        ":expiration_date" => $expiration_date,
        ":email"         => $email
    ]);

    return $stmt->rowCount() > 0;
}

function updatePasswordByResetToken($token, $hashed_password) {
    global $pdo;

    $stmt = $pdo->prepare("UPDATE users SET password_hash = :password, reset_token = NULL, reset_token_expiration = NULL, session = NULL, remember_token = NULL WHERE reset_token = :token");
    $stmt->execute([
        ":password" => $hashed_password,
        ":token"    => $token
    ]);

    return $stmt->rowCount() > 0;
}

?>