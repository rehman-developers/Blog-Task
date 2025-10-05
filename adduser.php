<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Add User</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<?php
session_start();
ob_start();
include 'conn.php';
include 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId("92817464279-eae3jnd4h11p015a3a0js86b147e8p59.apps.googleusercontent.com");
$client->setClientSecret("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");

//  First check if user is logged in via Google
if (isset($_SESSION['user'])) {
    $name = $_SESSION['user']['name'];
} 
//  Or check if user logged in via normal login form
elseif (isset($_SESSION['email'])) {
    $name = $_SESSION['name'];
} 
//  Otherwise send to login page
else {
    header('location:login.php');
    exit();
}
?>

<body class="bg-gray-100 flex h-screen">

    <!-- Sidebar -->
    <?php include 'sidebar.php';?>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <!-- Top Bar -->
        <?php include 'header.php';?>

        <section class="bg-gray-100 flex items-center justify-center min-h-screen">
            <div class="bg-white shadow-lg rounded-lg p-6 w-full m-2">
                <!-- User List Button -->
                <a href="userlist.php">
                    <button class="bg-blue-900 text-white px-6 py-2 rounded-md mb-6 font-medium">
                        User List
                    </button>
                </a>

                <!-- Form -->
                 <?php
                       if (isset($_POST['submit'])){
                         $name = $_POST['name'];
                         $email = $_POST['email'];
                         $password = $_POST['password'];
                         $cpassword = $_POST['cpassword'];
                         $login_method = $_POST['login_method'];

                         if($password === $cpassword){
                             $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                             //Insert into database
                             $insert = "INSERT INTO `users`(`name`, `email`, `password`, `login_method`) 
                             VALUES ('$name','$email','$hashedPassword', '$login_method')";

                             $connect = mysqli_query($conn, $insert);
                                header('location:userlist.php');
                         }
                    }
                    
                    ?>
                <form class="space-y-5" method = "POST" action = "">
                    <!-- Name -->
                    <div>
                        <label class="block mb-1 font-medium">Name</label>
                        <input type="text" name = "name"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block mb-1 font-medium">Email</label>
                        <input type="email" name= "email"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block mb-1 font-medium">Password</label>
                        <div class="relative">
                            <input type="password" name = "password"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 pr-10 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                            <span class="absolute inset-y-0 right-3 flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block mb-1 font-medium">Confirm Password</label>
                        <div class="relative">
                            <input type="password" name = "cpassword"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 pr-10 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                            <span class="absolute inset-y-0 right-3 flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </span>
                        </div>
                    </div>


                    <!-- Status -->
                    <div class="">
                        <label class="block mb-1 font-medium">N / G</label>
                        <select name ="login_method" class="w-full  border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-900">
                        <?php
                        // Fetch only distinct  login_method from users table
                        $sql = "SELECT DISTINCT login_method FROM `users`";
                        $options = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($options)) {           
                        ?>
                            <option value ="<?php echo $row['login_method'];?>"><?php echo ucfirst($row['login_method']); ?></option>
                            <?php } ?>
                         </select>
                    </div>
                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" name ="submit"
                            class="bg-blue-900 w-full text-white px-6 py-2 rounded-md font-medium hover:bg-blue-800 transition">
                            Add User
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Footer -->
        <?php include 'footer.php';?>
    </main>



</body>


</html>
<?php ob_end_flush(); ?>