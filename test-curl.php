<?php
$ch = curl_init("https://www.googleapis.com/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo "cURL OK — response start: " . htmlspecialchars(substr($response, 0, 200));
}
curl_close($ch);
?>