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



?>