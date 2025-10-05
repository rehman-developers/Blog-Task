<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<?php
include 'conn.php';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if($password === $cpassword){
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        //Insert into database
        $insert = "INSERT INTO `users`(`name`, `email`, `password`, `login_method`) 
        VALUES ('$name','$email','$hashedPassword', 'normal')";

        $connect = mysqli_query($conn, $insert);
        header('location:login.php');
    }
}

?>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg">
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Logo" class="w-16 h-16 filter grayscale">
        </div>

        <!-- Signup Form -->
        <form class="space-y-4" action="" method="post" enctype="multipart/form-data">
            <div>
                <label class="block text-gray-700 font-semibold">Name</label>
                <input type="text" name="name"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold">Email</label>
                <input type="email" name="email"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold">Confirm Password</label>
                <input type="password" name="cpassword"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-900">
            </div>

            <div class="flex justify-between items-center mt-4">
                <a href="login.php" class="text-blue-900 hover:underline">Already registered?</a>
                <button type="submit" name="submit"
                    class="bg-blue-900 text-white px-4 py-2 rounded-lg hover:opacity-90">Register</button>
            </div>
        </form>
    </div>
</body>

</html>