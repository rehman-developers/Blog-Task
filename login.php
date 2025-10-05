<?php
session_start();
include 'conn.php';

$error = "";

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Get user data by email
    $select = "SELECT * FROM `users` WHERE `email` = '$email' AND `login_method` = 'normal' LIMIT 1";
    $connection = mysqli_query($conn, $select);

    if ($connection && mysqli_num_rows($connection) > 0) {
        $fetch = mysqli_fetch_assoc($connection);

        // Verify password using password_verify
        if (password_verify($password, $fetch['password'])) {
            $_SESSION['name'] = $fetch['name'];
            $_SESSION['email'] = $fetch['email'];

            // Remember Me (store email only, NOT password)
            if (isset($_POST['remember'])) {
                setcookie('email', $email, time() + (86400 * 30), "/");
            }

            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg">

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Logo" class="w-16 h-16 filter grayscale">
        </div>

        <!-- Error Message -->
        <?php if (!empty($error)) : ?>
            <p class="mb-4 text-red-600 text-center font-semibold"><?php echo $error; ?></p>
        <?php endif; ?>

        <!-- Login Form -->
        <form class="space-y-4" action="" method="post">
            <div>
                <label class="block text-gray-700 font-semibold">Email</label>
                <input type="email" name="email" value="" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold">Password</label>
                <input type="password" name="password" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div class="flex justify-between items-center">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" class="form-checkbox">
                    <span>Remember me</span>
                </label>
                <a href="forgotpass.php" class="text-blue-900 hover:underline">Forgot your password?</a>
            </div>

            <button type="submit" name="submit"
                class="w-full bg-blue-900 text-white py-2 rounded-lg hover:opacity-90">Log In</button>

            <p class="text-center mt-4 text-gray-600">
                Don’t have an account?
                <a href="signup.php" class="text-blue-900 hover:underline">Register</a>
            </p>

            <!-- Google Login Button -->
            <a type="button" href="google-login.php"
                class="w-full flex items-center justify-center gap-2 bg-white border border-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg shadow-sm hover:bg-gray-50 transition">
                <svg class="w-5 h-5" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#EA4335"
                        d="M24 9.5c3.54 0 6.71 1.22 9.22 3.61l6.85-6.85C35.67 2.63 30.21.5 24 .5 14.62.5 6.5 5.93 2.73 13.78l7.98 6.2C12.83 14.26 17.92 9.5 24 9.5z" />
                    <path fill="#4285F4"
                        d="M46.5 24.5c0-1.59-.14-3.13-.4-4.5H24v9h12.7c-.55 2.9-2.2 5.36-4.7 7.04l7.2 5.58C43.84 37.33 46.5 31.41 46.5 24.5z" />
                    <path fill="#FBBC05"
                        d="M10.71 28.98A14.4 14.4 0 019.5 24c0-1.74.31-3.42.88-4.98l-7.98-6.2C.81 16.42 0 20.1 0 24c0 3.9.81 7.58 2.4 11.18l8.31-6.2z" />
                    <path fill="#34A853"
                        d="M24 48c6.48 0 11.92-2.13 15.89-5.8l-7.2-5.58c-2.12 1.42-4.82 2.26-8.69 2.26-6.08 0-11.17-4.76-12.71-11.08l-8.31 6.2C6.5 42.07 14.62 48 24 48z" />
                </svg>
                Continue with Google
            </a>

        </form>
    </div>
</body>

</html>
