<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User List</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<?php
session_start();
ob_start();

include 'conn.php';
//  Or check if user logged in via normal login form
if (isset($_SESSION['email'])) {
    $name = $_SESSION['name'];
} 
 
?>
<body class="bg-gray-100 flex h-screen">

    <!-- Sidebar -->
    <?php include 'sidebar.php';?>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <?php include 'header.php';?>

        <!-- Content Area -->
        <section class="bg-gray-100 flex items-center justify-center p-6">
            <div class="bg-white shadow-lg rounded-lg w-full p-4">

                <div class="bg-gray-200 p-4 mb-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold">User List</h2>
                        <a href="adduser.php">
                            <button class="bg-blue-900 text-white px-4 py-2 rounded-md flex items-center gap-2">
                                + Add New User
                            </button>
                        </a>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex items-center justify-between  mb-4">
                    <div class="">
                        <label class="text-sm">Show
                            <select class="border border-gray-300 rounded px-2 py-1 text-sm">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                            </select> entries
                        </label>
                    </div>
                    <div>
                        <input type="text" placeholder="Search users..."
                            class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none" />
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <?php
                    // Fetch users from database
                        $sql = "SELECT * FROM users";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0){
                        
                    ?>
                    <table class="w-full border-collapse">
                        <thead class=" border-b">
                            <tr class="text-left text-sm text-gray-600">
                                <th class="py-2 px-4">Name</th>
                                <th class="py-2 px-4">Email</th>
                                <th class="py-2 px-4">Login_Method</th>
                                <th class="py-2 px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <!-- Row -->
                             <?php
                             while ($row = mysqli_fetch_assoc($result)) {
                             ?>
                            <tr class="border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <?php echo $row['name']; ?>
                                </td>
                                <td class="py-3 px-4"> <?php echo $row['email'] ?></td>
                                <td class="py-3 px-4"> <?php echo $row['login_method'] ?></td>
                                   <td class="py-3 px-4 flex gap-2">
                                    <a href="edituser.php?id=<?php echo $row['id'] ?>"><button class="bg-green-500 text-white px-3 py-1 rounded text-xs">Edit</button></a>
                                    <a href="deluser.php?id=<?php echo $row['id'] ?>"><button class="bg-red-500 text-white px-3 py-1 rounded text-xs">Delete</button></a>
                                </td>
                                
                              
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php } ?>
                </div>

                <div class="flex items-center justify-between text-sm text-gray-600 mt-4">
                    <p>Showing 1 to 6 of 6 entries</p>
                    <div class="flex gap-1">
                        <button class="px-3 py-1 border rounded bg-blue-600 text-white">1</button>
                        <button class="px-3 py-1 border rounded">2</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <?php include 'footer.php';?>
    </main>



</body>


</html>
<?php ob_end_flush(); ?>