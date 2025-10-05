<?php
include 'conn.php';

$token = $_GET['reset'];
$email = $_GET['email'];
$token_hash = hash('sha256', $token);

$sql = "SELECT * FROM `users` WHERE `reset_link`='$token_hash' AND `reset_linkE` > NOW() LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    die("Invalid or expired reset link.");
}

if (isset($_POST['submit'])) {
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if ($password === $cpassword) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $update = "UPDATE `users` 
                   SET `password`='$hashedPassword', `reset_link`=NULL, `reset_linkE`=NULL 
                   WHERE `email`='$email'";
        if (mysqli_query($conn, $update)) {
            header("Location: login.php");
            exit;
        }
    } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="w-full max-w-md">
        <div class="flex justify-center mb-6">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Logo" class="w-16 h-16 filter grayscale">
        </div>
        <section class="p-6 bg-white rounded-lg shadow-xl">
            <form method="POST" class="space-y-4">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" readonly value="<?php echo htmlspecialchars($email); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-300 focus:border-blue-500">
                </div>
                <div>
                    <label for="cpassword" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" id="cpassword" name="cpassword" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-300 focus:border-blue-500">
                </div>
                <div class="flex items-center justify-end">
                    <button type="submit" name="submit"
                        class="bg-black text-white py-2 px-4 rounded-md font-medium">
                        Reset Password
                    </button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>