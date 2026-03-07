<?php
require_once __DIR__ . '/../../connection.php';

function createUser($username, $email, $password, $session_id, $origin){    
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, session, origin) VALUES (:username, :email, :password_hash, :session_id, :origin)");

    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $password,
        ':session_id' => $session_id,
        ':origin' => $origin
    ]);
    echo "user created";
    return $pdo->lastInsertId();
}

?>