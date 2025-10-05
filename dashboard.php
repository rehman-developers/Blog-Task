<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Admin Panel</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<?php
session_start();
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

 <?php include 'sidebar.php';?>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
  <?php include 'header.php';?>

        <!-- Welcome Section -->
        <section class="p-6">
            <div class="flex items-center gap-2">
                <h2 class="w-12 h-12 bg-blue-800 rounded-xl flex items-center justify-center">
                    <i data-lucide="home" class="w-8 h-8 text-white"></i>
                </h2>
                <div class="">
                    <p class="text-2xl font-bold">Welcome back, admin</p>
                    <p class="text-gray-500">Here's what's happening with your Sysfoc today</p>
                </div>
            </div>

            <!-- Cards -->
            <div class="grid md:grid-cols-3 gap-6 mt-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-blue-100 rounded flex items-center justify-center">
                            <i data-lucide="user" class="w-6 h-6 text-blue-500"></i>
                        </div>
                        <h3 class="font-bold">Your Profile</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Update your account information and preferences</p>
                    <a href="#" class="text-blue-600 font-medium flex items-center gap-1">
                        Manage Profile &gt;
                    </a>
                </div>


                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-purple-100 rounded flex items-center justify-center">
                            <i data-lucide="layout-dashboard" class="w-6 h-6 text-purple-500"></i>
                        </div>
                        <h3 class="font-bold">Dashboard</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Access your main control panel and analytics</p>
                    <a href="#" class="text-purple-600 font-medium flex items-center gap-1">
                        Open Dashboard &gt;
                    </a>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-green-100 rounded flex items-center justify-center">
                            <i data-lucide="help-circle" class="w-6 h-6 text-green-500"></i>
                        </div>
                        <h3 class="font-bold">Need Help?</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Get support and assistance from our team</p>
                    <a href="#" class="text-green-600 font-medium flex items-center gap-1">
                        Contact Support <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Quick Stats -->
        <section class="p-6">
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="font-bold text-lg">Quick Stats</h3>
                </div>
                <div class="p-6 grid grid-cols-3 text-center">
                    <div>
                        <p class="text-2xl font-bold">06:00</p>
                        <p class="text-gray-500">Current Time</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">Sep 17, 2025</p>
                        <p class="text-gray-500">Today's Date</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-green-600">Online</p>
                        <p class="text-gray-500">System Status</p>
                    </div>
                </div>
            </div>
        </section>

      
        <?php include 'footer.php';?>
    </main>
   <script>
        lucide.createIcons();
    </script>
</body>

</html>