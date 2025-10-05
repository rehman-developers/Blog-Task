<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Blog | Sysfoc-Task</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<?php
include 'conn.php';
session_start();
ob_start();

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
        <section class="bg-gray-100 flex justify-center items-center min-h-screen">

            <div class="bg-white shadow-md rounded-lg p-6 w-full m-4">
                <!-- Header Button -->
                <div class="flex justify-start mb-4">
                    <a href="manageblog.php"
                        class="bg-blue-900 hover:bg-blue-900 text-white text-sm font-medium px-4 py-2 rounded-md shadow">
                        Blog List
                    </a>
                </div>
                <?php
                $id = $_GET['id'];
                $fetch = "SELECT *FROM `blogs` WHERE id = $id";
                $result = mysqli_query($conn,$fetch);
                while($row = mysqli_fetch_assoc($result)){
                    $gettitle = $row['title_name'];
                    $getslug = $row['slug'];
                    $getcategory = $row['category'];
                }



                if(isset($_POST['submit'])){
                    $update_id = $_GET['id'];
                    $title  = $_POST['title'];
                    $slug = $_POST['slug'];
                    $category = $_POST['category'];
                    $content = $_POST['content'];
                    $image = $_FILES['image'];
                    $image_name = $image['name'];
                    move_uploaded_file($image['tmp_name'], "BlogImg/".$image_name);

                    $edit = "UPDATE `blogs` SET `title_name`='$title',`slug`='$slug',`category`='$category',
                    `content`='$content',`image`='$image_name' WHERE id = $update_id;";

                    $connect = mysqli_query($conn,$edit);
                    header("Location: manageblog.php");
                }
                ?>

                <!-- Form -->
                <form class="space-y-4" method ="post" enctype="multipart/form-data">

                    <!-- Title -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Title (H1)</label>
                        <input type="text" name = "title" <?php echo "value='$gettitle'" ?>
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Slug -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Slug</label>
                        <input type="text" name = "slug" <?php echo "value='$getslug'" ?>
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Meta Title -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Category</label>
                        <input type="text" name = "category" <?php echo "value='$getcategory'" ?>
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Content -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Content</label>
                        <textarea rows="6" placeholder="Start writing..." name = "content"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Image</label>

                        <input type="file" id="imageInput" name = "image"
                            class="block text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                     </div>
                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" name = "submit"
                            class="w-full bg-blue-900 hover:bg-blue-800 text-white text-lg font-medium p-1.5 rounded-md shadow">
                            Add Blog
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