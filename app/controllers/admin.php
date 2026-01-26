<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../models/connection.php';
require_once __DIR__ . '/../models/DAO/user/read.php';
require_once __DIR__ . '/../models/DAO/user/delete.php';

$currentUser = requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$deleteId = $_POST['delete_user_id'] ?? null;

	if ($deleteId && (int)$deleteId !== (int)$currentUser['id']) {
		deleteUserById((int)$deleteId);
	}

	header("Location: index.php?action=admin");
	exit;
}

$users = getAllUsers();


require __DIR__ . '/../views/admin.view.php';
?>