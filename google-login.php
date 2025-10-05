<?php
include 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId("92817464279-eae3jnd4h11p015a3a0js86b147e8p59.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setApplicationName("Web client for localhost");
$client->setRedirectUri("http://localhost/SysfocUI/google-callback.php");
$client->addScope("email");
$client->addScope("profile");
session_start();

$login_url = $client->createAuthUrl();
header("Location: " . $login_url);
exit;
?>