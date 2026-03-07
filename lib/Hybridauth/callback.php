<?php
require_once __DIR__ . '/../../app/controllers/common.php';
require_once __DIR__ . '/../../app/models/DAO/user/create.php';
require_once __DIR__ . '/../../app/models/DAO/user/read.php';
require_once __DIR__ . '/../../app/models/DAO/user/update.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

$config = [
    'callback' => $_ENV['APP_URL'] . '/lib/Hybridauth/callback.php',
    'providers' => [
        'Google' => [
            'enabled' => true,
            'keys' => [
                'id'     => $_ENV['GOOGLE_CLIENT_ID'],
                'secret' => $_ENV['GOOGLE_CLIENT_SECRET'],
            ],
            'scope' => 'openid profile email',
        ],
    ],
];

try {
    $hybridauth  = new Hybridauth\Hybridauth($config);
    $adapter     = $hybridauth->authenticate('Google');
    $userProfile = $adapter->getUserProfile();
} catch (\Exception $e) {
    header('Location: ../../index.php?action=login&error=google_auth_failed');
    exit;
}

// Use the full email as the unique DB key, local part (before @) as display name
$googleEmail   = $userProfile->email;
$displayName   = strstr($googleEmail, '@', true); // e.g. "john" from "john@gmail.com"

if (empty($googleEmail)) {
    header('Location: ../../index.php?action=login&error=google_auth_failed');
    exit;
}

if (emailAlreadyExists($googleEmail)) {
    $dbUser = getUserByEmail($googleEmail);

    session_regenerate_id(true);
    $new_session_id = session_id();

    setNewUserSessionId($dbUser['id'], $new_session_id);

    $_SESSION['user_id']      = $dbUser['id'];
    $_SESSION['username']     = $displayName;
    $_SESSION['user_isAdmin'] = (bool)($dbUser['isAdmin'] ?? false);

    setcookie('NON_FRESH_SESS', '1', time() + 3600, '/');

    $remember_token = bin2hex(random_bytes(32));
    setRememberToken($dbUser['id'], $remember_token);
    setcookie('remember_me', $remember_token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
    setcookie('remember_user', $dbUser['id'], time() + (30 * 24 * 60 * 60), '/', '', false, true);

    header('Location: ../../index.php?action=charts');
    exit;
} else {
    // Check if the derived display name is already taken by another user
    if (usernameAlreadyExists($displayName)) {
        header('Location: ../../index.php?action=login&error=google_username_taken&username=' . urlencode($displayName));
        exit;
    }

    session_regenerate_id(true);
    $new_session_id = session_id();

    $newUserId = createUser($displayName, $googleEmail, null, $new_session_id, 'google');

    $_SESSION['user_id']      = $newUserId;
    $_SESSION['username']     = $displayName;
    $_SESSION['user_isAdmin'] = false;

    setcookie('NON_FRESH_SESS', '1', time() + 3600, '/');

    $remember_token = bin2hex(random_bytes(32));
    setRememberToken($newUserId, $remember_token);
    setcookie('remember_me', $remember_token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
    setcookie('remember_user', $newUserId, time() + (30 * 24 * 60 * 60), '/', '', false, true);

    header('Location: ../../index.php?action=charts');
    exit;
}
