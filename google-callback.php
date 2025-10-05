<?php
require __DIR__ . '/vendor/autoload.php';
include 'conn.php'; // ✅ DB connection add kiya
session_start();

$client = new Google_Client();
$client->setClientId("92817464279-eae3jnd4h11p015a3a0js86b147e8p59.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setApplicationName("Web client for localhost");
$client->setRedirectUri("http://localhost/SysfocUI/google-callback.php");
$client->addScope("email");
$client->addScope("profile");

// === DEBUG / LOCAL FIX: use Guzzle with verify=false (only for local dev)
$guzzle = new \GuzzleHttp\Client([
    'verify'  => false,
    'timeout' => 15,
]);
$client->setHttpClient($guzzle);

// === main flow
if (!isset($_GET['code'])) {
    echo "No code received from Google.";
    exit;
}

try {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    echo "<h3>DEBUG: token dump</h3><pre>";
    var_dump($token);
    echo "</pre>";

    if (!$token || isset($token['error'])) {
        $err = $token['error_description'] ?? $token['error'] ?? 'Empty token or unknown error';
        echo "<h3>Token error:</h3>" . htmlspecialchars($err);
        exit;
    }

    $client->setAccessToken($token);
    $_SESSION['access_token'] = $token;

    $oauth = new Google_Service_Oauth2($client);
    $userInfo = $oauth->userinfo->get();

    // ✅ DB escape values (now $conn is available)
    $google_id = mysqli_real_escape_string($conn, $userInfo->id);
    $name      = mysqli_real_escape_string($conn, $userInfo->name);
    $email     = mysqli_real_escape_string($conn, $userInfo->email);
    $picture   = mysqli_real_escape_string($conn, $userInfo->picture);

    // ✅ Check if user already exists
    $checkUser = mysqli_query($conn, "SELECT * FROM `users` WHERE email='$email' OR oauth_uid='$google_id' LIMIT 1");

    if ($checkUser && mysqli_num_rows($checkUser) > 0) {
        $user = mysqli_fetch_assoc($checkUser);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['email']   = $user['email'];
    } else {
        // Insert new Google user
        $insert = "INSERT INTO `users` 
                    (`name`, `email`, `password`, `oauth_uid`, `picture`, `login_method`) 
                   VALUES 
                    ('$name', '$email', NULL, '$google_id', '$picture', 'google')";
        mysqli_query($conn, $insert);
        $newUserId = mysqli_insert_id($conn);

        $_SESSION['user_id'] = $newUserId;
        $_SESSION['name']    = $name;
        $_SESSION['email']   = $email;
    }

    header("Location: dashboard.php");
    exit;

} catch (\GuzzleHttp\Exception\RequestException $gEx) {
    echo "Guzzle RequestException: " . $gEx->getMessage();
    if ($gEx->hasResponse()) {
        echo "<h4>Response body:</h4><pre>" . $gEx->getResponse()->getBody() . "</pre>";
    }
    exit;
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage();
    exit;
}
?>