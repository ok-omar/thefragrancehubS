<?php
require_once __DIR__ . '/../../connection.php';
function deleteUserById($id){
	global $pdo;

	$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
	$stmt->bindValue(':id', $id, PDO::PARAM_INT);
	return $stmt->execute();
}

?>