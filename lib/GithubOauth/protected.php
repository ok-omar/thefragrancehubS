<?php
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Dotenv\Dotenv;
include '../../app/models/DAO/user/create.php';
include '../../app/models/DAO/user/read.php';
include '../../app/models/DAO/user/update.php';
include '../../vendor/autoload.php';

session_start();

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();


function getUser() {
    if(empty($_COOKIE['github_access_token'])) {
        return false;
    }

    $apiUrl = "https://api.github.com/user";

    $client = new Client();

    try {
        $response = $client->get($apiUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $_COOKIE['github_access_token'],
                'Accept' => 'application/json',
            ]
        ]);

        if($response->getStatusCode() == 200) {
            return json_decode($response->getBody()->getContents());
        }
        return false;
    }
    catch(RequestException $e) {
        return false;
    }
}


$githubUser = false;
$githubUser = getUser();

if (!$githubUser) {
    header("Location: ../../index.php?action=login&error=github_auth_failed");
    exit;
}

// check if the user already exists
if (userExists($githubUser->login)){
    // User exists - get from database and login
    $dbUser = getUserByUsername($githubUser->login);
    
    session_regenerate_id(true);
    $new_session_id = session_id();
    
    setNewUserSessionId($dbUser['id'], $new_session_id);
    
    $_SESSION['user_id'] = $dbUser['id'];
    $_SESSION['username'] = $dbUser['username'];
    $_SESSION['user_isAdmin'] = (bool)($dbUser['isAdmin'] ?? false);
    
    setcookie('NON_FRESH_SESS', '1', time() + 3600, "/");

    $remember_token = bin2hex(random_bytes(32));
    setRememberToken($dbUser['id'], $remember_token);
    setcookie('remember_me', $remember_token, time() + (30 * 24 * 60 * 60), "/", "", false, true);
    setcookie('remember_user', $dbUser['id'], time() + (30 * 24 * 60 * 60), "/", "", false, true);

    header("Location: ../../index.php?action=charts");
    exit;
} else {
    // Create new user
    session_regenerate_id(true);
    $new_session_id = session_id();
    
    $newUserId = createUser($githubUser->login, null, null, $new_session_id, 'github');
    
    $_SESSION['user_id'] = $newUserId;
    $_SESSION['username'] = $githubUser->login;
    $_SESSION['user_isAdmin'] = false;
    
    setcookie('NON_FRESH_SESS', '1', time() + 3600, "/");
    
    $remember_token = bin2hex(random_bytes(32));
    setRememberToken($newUserId, $remember_token);
    setcookie('remember_me', $remember_token, time() + (30 * 24 * 60 * 60), "/", "", false, true);
    setcookie('remember_user', $newUserId, time() + (30 * 24 * 60 * 60), "/", "", false, true);
    
    header("Location: ../../index.php?action=charts");
    exit;
}

?>