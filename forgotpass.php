<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<?php
include 'conn.php';

$success = false;
$error = false;

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $token = bin2hex(random_bytes(16));
    $token_hash = hash('sha256', $token);
    $expiry = date("Y-m-d H:i:s", time() + 60 * 30);

    $update = "UPDATE `users` SET `reset_link`='$token_hash',`reset_linkE`='$expiry' WHERE `email` = '$email'";
    $result = mysqli_query($conn, $update);

    if ($result && mysqli_affected_rows($conn) > 0) {
        include 'mailer.php';

        try {
            $mail->clearAllRecipients();
            $mail->addAddress($email);
            $mail->setFrom('something@domain.com', 'Test');

            $mail->isHTML(true);
            $mail->Subject = 'Your Password Reset Link';
            $mail->Body = "<b>Hello!</b><br>You requested a password reset.<br>
            <a href='http://localhost/SysfocUI/resetpass.php?email=$email&reset=$token'>Reset Password</a><br>
            This link will expire in 30 minutes.";

            if ($mail->send()) {
                $success = true;
            } else {
                $error = "Failed to send email.";
            }
        } catch (Exception $e) {
            $error = "Mailer error: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Email not found in our records.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md">
        <div class="flex justify-center mb-6">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Logo" class="w-16 h-16 filter grayscale">
        </div>
        <section class="bg-white p-6 rounded-2xl shadow-xl">
            <p class="text-start text-sm text-gray-600 mb-6">
                Forgot your password? Enter your email to get a reset link.
            </p>

            <?php if ($success): ?>
                <p class="mt-4 text-green-600 font-medium">
                     We have emailed your password reset link.
                </p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p class="mt-4 text-red-600 font-medium">
                     <?php echo $error; ?>
                </p>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" required
                        class="mt-1 block w-full rounded-md border p-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
                </div>
                <div class="flex items-center justify-end">
                    <button type="submit" name="submit"
                        class="w-70 bg-black text-white py-2 px-4 rounded-md font-medium">
                        Email Password Reset Link
                    </button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
