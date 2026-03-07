<?php
require_once __DIR__ . '/../../connection.php';

function emailAlreadyExists($email) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);

    return $stmt->fetch() !== false;
}

function usernameAlreadyExists($username){
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);

    return $stmt->fetch() !== false;
}

function isUserValid($username, $password_hash){
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password_hash = :password_hash LIMIT 1");
    $stmt->execute([
        ":username" => $username,
        ":password_hash" => $password_hash]);

    return $stmt->fetch() !== false;
}

function getUserIdByUsername($username){
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([":username" => $username]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['id'] : null; 
}

function getAllUsers(){
    global $pdo;

    $stmt = $pdo->query("SELECT id, username, email, isAdmin FROM users ORDER BY id ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getUserByUsername($username){
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([":username" => $username]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getUserById($id){
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([":id" => $id]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getUserByRememberToken($token) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = :token LIMIT 1");
    $stmt->execute([":token" => $token]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function userExists($username){
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT username FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([":username" => $username]);
    
    return $stmt->fetch() !== false;
}

function getUserByResetToken($token) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = :token LIMIT 1");
    $stmt->execute([":token" => $token]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getUserByEmail($email) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([":email" => $email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>