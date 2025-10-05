<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User List | Edit User</title>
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


        <section>

        <?php
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $select = "SELECT * FROM `users` WHERE id = '$id'";
            $result = mysqli_query($conn, $select);
            if(mysqli_num_rows($result) > 0){
                $row = mysqli_fetch_assoc($result);
                $getname = $row['name'];
                $getemail = $row['email'];
            }
        }
        ?>
        <?php
        if(isset($_POST['submit'])){
            $name  = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $cpassword = $_POST['cpassword'];
            if ($password === $cpassword){
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                //Update the database
                $update  = "UPDATE `users` SET `name`='$name',`email`='$email',`password`='$hashedPassword' WHERE id = '$id'";
                mysqli_query($conn, $update);
                header('location: userlist.php');

            }
        }
         ?>
            <div class="min-h-screen flex items-start justify-center p-4">
                <!-- Container -->
                <div class="w-full">

                    <!-- Card -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <!-- Header -->
                        <div class="px-8 py-6 border-b">
                            <h1 class="text-2xl font-semibold text-slate-900">User List | Edit User</h1>
                        </div>

                        <!-- Content -->
                        <div class="px-8 py-8">
                            <form class="space-y-6" method ="post" action="">

                                <!-- Name -->
                                <div>
                                    <label class="block text-slate-600 mb-2">Name</label>
                                    <input type="text" name = "name" value="<?php echo $getname ?>"
                                        class="w-full border border-slate-300 rounded-md px-4 py-3 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400" />
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-slate-600 mb-2">Email</label>
                                    <input type="email" name = "email" value ="<?php echo $getemail ?>"
                                        class="w-full border border-slate-300 rounded-md px-4 py-3 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400" />
                                </div>

                                <!-- Password -->
                                <div>
                                    <label class="block text-slate-600 mb-2">Password <span
                                            class="text-sm font-normal text-slate-400">(leave blank to keep
                                            unchanged)</span></label>
                                    <div class="relative">
                                        <input id="password" type="password" placeholder="" name = "password"
                                            class="w-full border border-slate-300 rounded-md px-4 py-3 pr-12 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400" />
                                        <button type="button"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400"
                                            onclick="toggleVisibility('password', this)">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="lucide-eye w-5 h-5"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label class="block text-slate-600 mb-2">Confirm Password</label>
                                    <div class="relative">
                                        <input id="confirm_password" type="password" placeholder="" name= "cpassword"
                                            class="w-full border border-slate-300 rounded-md px-4 py-3 pr-12 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400" />
                                        <button type="button"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400"
                                            onclick="toggleVisibility('confirm_password', this)">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="lucide-eye w-5 h-5"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Save Button -->
                                <div class="pt-4 border-t">
                                    <div class="flex justify-end">
                                        <button type="submit" name = "submit"
                                            class="inline-flex items-center gap-2 bg-slate-900 text-white px-6 py-2 rounded-md hover:opacity-95">
                                            Save Changes
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- Footer -->
        <?php include 'footer.php';?>
    </main>
    <script>
        // Toggle password visibility and swap icon class (simple)
        function toggleVisibility(inputId, btn) {
            var el = document.getElementById(inputId);
            if (!el) return;
            if (el.type === 'password') {
                el.type = 'text';
                // change icon to eye-off
                btn.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.223-3.506M3 3l18 18"/>
          </svg>`;
            } else {
                el.type = 'password';
                btn.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>`;
            }
        }

        // render lucide icons (if using lucide lib)
        // if (window.lucide) {
        //     lucide.createIcons();
        // }
    </script>
</body>
</html>

<?php ob_end_flush(); ?>