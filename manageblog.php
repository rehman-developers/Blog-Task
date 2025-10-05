<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog | Sysfoc-Task</title>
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

//Set Variables
$recordPerPage = isset($_GET['recordPage']) ? (int)$_GET['recordPage'] : 5;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if($recordPerPage < 1) $recordPerPage = 5;
if($currentPage < 1) $currentPage = 1;

//Search Filter
$whereClause = "";
if(!empty($search)){
    $searchTerm = mysqli_real_escape_string($conn, $search);
    $whereClause = "WHERE title_name LIKE '%$searchTerm%' OR content LIKE '%$searchTerm%'";
}
// Total Record Count
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM blogs $whereClause");
$totalRow = mysqli_fetch_assoc($totalQuery);
$totalRecord = $totalRow['total'];


//Total Pages 

$totalPages = ceil($totalRecord / $recordPerPage);
if($currentPage > $totalPages && $totalPages > 0){
    $currentPage = $totalPages;
}

//Current Page Fetch Data from database table blogs

$offset = ($currentPage - 1) * $recordPerPage;
$result = mysqli_query($conn,"SELECT * FROM blogs $whereClause LIMIT $recordPerPage OFFSET $offset");
?>

<body class="bg-gray-100 flex h-screen">

    <!-- Sidebar -->
    <?php include 'sidebar.php';?>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <?php include 'header.php';?>

        <!-- Content Area -->

        <section class="bg-gray-100 flex justify-center items-start min-h-screen p-6">

            <div class="bg-white shadow-md rounded-lg p-6 w-full">

                <div>
                    <div class="bg-gray-200 p-4 mb-6">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold"></h2>
                            <a href="addblog.php">
                                <button class="bg-blue-900 text-white px-4 py-2 rounded-md flex items-center gap-2">
                                    + Add Blog
                                </button>
                            </a>
                        </div>
                    </div>

                    <!-- Controls -->
                    <div class="flex items-center justify-between  mb-4">
                        <!-- Records Per Page Dropdown -->
                          <form method="GET" class="mb-4">
                              <label>Records per page:</label>
                              <select name="recordPage" onchange="this.form.submit()"
                                      class="border border-gray-300 rounded-md px-3 py-2">
                                  <option value="5"  <?= $recordPerPage==5  ? 'selected':'' ?>>5</option>
                                  <option value="10" <?= $recordPerPage==10 ? 'selected':'' ?>>10</option>
                                  <option value="20" <?= $recordPerPage==20 ? 'selected':'' ?>>20</option>
                              </select>
                              <?php if (!empty($search)) { ?>
                                  <input type="hidden" name="search" value="<?php $search ?>">
                              <?php } ?>
                          </form>
                           <!--Search Form  -->
                       <form method = "GET">
                             <input type="text" name="search" placeholder="Search..." value = "<?php $search ?>"
                                class="border border-gray-300 rounded px-3 py-1 text-sm">
                            <button type="submit" class="bg-blue-900 text-white px-3 py-1 rounded-md text-sm">Search</button>
                       <?php if(!empty($search)){?>
                            <a href="?recordPage=<?= $recordPerPage?>">
                            <button class="bg-gray-600 text-white rounded-md px-2 py-1">Clear</button>
                        </a>
                        <?php }?>
                        </form>
 
                </div>





                <!-- Table -->
                <div class="overflow-x-auto">
                  
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-gray-700 text-sm font-medium">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Slug</th>
                                <th class="px-4 py-2 border">H1/Blog Name</th>
                                <th class="px-4 py-2 border">Category</th>
                                <th class="px-4 py-2 border">Posted By</th>
                                <th class="px-4 py-2 border">Image</th>
                                <th class="px-4 py-2 border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Row Example -->
                             <?php
                                 // Fetch blogs from database blog table
                                 if(mysqli_num_rows($result)>0){
                                 while ($row = mysqli_fetch_assoc($result)){
                                 ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 border text-sm"><?php echo $row['id'];?></td>
                                <td class="px-4 py-3 border text-sm truncate max-w-[150px]">
                                    <?php echo $row['slug'];?></td>
                                <td class="px-4 py-3 border text-sm"><?php echo $row['title_name'];?></td>
                                <td class="px-4 py-3 border text-sm"><?php echo $row['category'];?></td>
                                <td class="px-4 py-3 border text-sm"><?php echo $row['posted_by'];?></td>
                                <td class="px-4 py-3 border">
                                    <img src="BlogImg/<?php echo $row['image'];?>" alt="Blog Image" class="rounded-md w-16 h-12 object-cover">
                                </td>
                                <td class="px-4 py-3 border">
                                    <div class="flex space-x-2">
                                        <a href="editblog.php?id=<?php echo $row['id'];?>">
                                            <button class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-md">
                                                <i data-lucide="edit" class="w-5 h-5"></i>
                                            </button>
                                        </a>
                                        <a href="delblog.php?id=<?php echo $row['id'];?>">
                                            <button class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md">
                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                            </button>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                            <?php } else{ ?>
                            <tr>
                                <td colspan= "6" class="text-center p-2">No Record Found</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php if($totalRecord > 0){?>
                    <div class="flex items-center justify-between text-sm text-gray-600 mt-4">
                        <p>Showing <?php echo $offset+1 ?> to <?= min($offset + $recordPerPage, $totalRecord)?> of <?php echo $totalRecord?> entries</p>
                        <div class="flex gap-1">
                            <?php if($currentPage > 1){?>
                            <a href="?page=<?=$currentPage-1?>&recordPage=<?=$recordPerPage?>&search=<?=$search?>">
                                <button class="px-3 py-1 border rounded bg-blue-900 text-white">Prev</button>
                            </a>
                            <?php } ?>
                            <?php if($currentPage < $totalPages){?>
                            <a href="?page=<?=$currentPage+1?>&recordPage=<?=$recordPerPage?>&search=<?=$search?>">
                                <button class="px-3 py-1 border rounded bg-blue-900 text-white">Next</button>
                            </a>
                            <?php } ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

        </section>
        <!-- Footer -->
        <?php include 'footer.php';?>
    </main>


</body>
<script>
    lucide.createIcons();
</script>

</html>

