<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage News | Sysfoc-Task</title>
    <link rel="stylesheet" href="src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<?php
session_start();
ob_start();

include 'conn.php';
if (isset($_SESSION['email'])) {
    $name = $_SESSION['name'];
}

// --- STEP 1: Variables --- 
$recordsPerPage = isset($_GET['records_per_page']) ? (int)$_GET['records_per_page'] : 5;
$currentPage    = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search         = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($recordsPerPage < 1) $recordsPerPage = 5;
if ($currentPage < 1) $currentPage = 1;

// --- STEP 2: Search Filter ---
$whereClause = "";
if (!empty($search)) {
    $searchTerm = mysqli_real_escape_string($conn, $search);
    $whereClause = " WHERE title LIKE '%$searchTerm%' OR content LIKE '%$searchTerm%'";
}

// --- STEP 3: Total Records Count ---
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM news $whereClause");
$totalRow = mysqli_fetch_assoc($totalQuery);
$totalRecords = $totalRow['total'];

// Total Pages
$totalPages = ceil($totalRecords / $recordsPerPage);
if ($currentPage > $totalPages && $totalPages > 0) {
    $currentPage = $totalPages;
}

// --- STEP 4: Current Page Data Fetch ---
$offset = ($currentPage - 1) * $recordsPerPage;
$result = mysqli_query($conn, "SELECT * FROM news $whereClause LIMIT $recordsPerPage OFFSET $offset");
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
                        <h2 class="text-lg font-semibold">News List</h2>
                        <a href="addnews.php">
                            <button class="bg-blue-900 text-white px-4 py-2 rounded-md flex items-center gap-2">
                                + Add News
                            </button>
                        </a>
                    </div>
                </div>

                <!-- Controls -->
                <div class="flex items-center justify-between  mb-4">
                    <!-- Records Per Page Dropdown -->
                   <form method = "GET">
                         <label class="text-sm">Show
                            <select name = "records_per_page" onchange="this.form.submit()"
                             class="border border-gray-300 rounded px-2 py-1 text-sm">
                                <option value="5" <?= $recordsPerPage==5   ? 'selected' : ''?>>5</option>
                                <option value="10" <?= $recordsPerPage==10 ? 'selected' : ''?>>10</option>
                                <option value="20" <?= $recordsPerPage==20 ? 'selected' : ''?>>20</option>
                            </select> entries
                        </label>
                        <?php if(!empty($search)){?>
                            <input type="hidden" name="search" value="<?= $search ?>">
                            <?php } ?>
                    </form>
 
                   <!-- Search Form -->
                    <form method = "GET">
                        <input type="text" name= "search" placeholder="Search users..." value ="<?= $search ?>"
                            class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none" />
                            <button type="submit" class="bg-blue-900 p-0.5 text-white rounded-md">Search</button>
                            <?php if(!empty($search)){ ?>
                                <a href="?records_per_page=<?= $recordsPerPage?>" class="bg-gray-600 text-white p-1 rounded-md">Clear</a>
                                <?php } ?>
                    </form>
                </div>
                <!-- Table -->
                <div class="overflow-x-auto">
                   
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-gray-700 text-sm font-medium">
                                <th class="px-4 py-2 border">Title</th>
                                <th class="px-4 py-2 border">Slug</th>
                                <th class="px-4 py-2 border">Image</th>
                                <th class="px-4 py-2 border">Created At</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php 
                                // Fetch news from database news table
                                if(mysqli_num_rows($result)>0){
                                 while ($row = mysqli_fetch_assoc($result)){
                                 ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 border text-sm"><?php echo $row['title'];?></td>
                                <td class="px-4 py-3 border text-sm"><?php echo $row['slug'];?></td>
                                <td class="px-4 py-3 border">
                                    <img src="NewsImg/<?php echo $row['image'];?>" alt="" class="rounded-md w-16 h-12 object-cover">
                                </td>
                                <td class="px-4 py-3 border text-sm"><?php echo $row['created_at'];?></td>
                                <td class="px-4 py-3 border text-green-800 text-sm"><?php echo $row['status'];?></td>
                                <td class="px-4 py-3 border">
                                    <div class="flex space-x-2">
                                        <a href="editnews.php?id=<?php echo $row['id'];?>">
                                            <button class="bg-green-500 hover:bg-green-600 text-white px-2 rounded-md">
                                                <i class="fa fa-pen"></i>Edit
                                            </button>
                                        </a>
                                        <a href="delnews.php?id=<?php echo $row['id'];?>">
                                            <button class="bg-red-500 hover:bg-red-600 text-white px-2 rounded-md">
                                                <i class="fa fa-trash"></i>Delete
                                            </button>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                            <?php } else{ ?>
                                <tr>
                                    <td colspan="6" class="text-center p-4">No Record found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <!-- Pagination -->
                    <div class="flex items-center justify-between text-sm text-gray-600 mt-4">
                        <p>Showing <?= $offset + 1 ?> to <?= min($offset + $recordsPerPage,$totalRecords) ?> of <?= $totalRecords?> entries</p>
                        <div class="flex gap-1">
                            <?php if($currentPage>1){?>
                            <a href="?page=<?= $currentPage-1 ?>&records_per_page=<?= $recordsPerPage ?>&search=<?= urlencode($search) ?>">
                                <button class="px-3 py-1 border rounded bg-blue-900 text-white">Prev</button>
                            </a>
                            <?php } ?>
                            <?php if($currentPage<$totalPages){?>
                            <a href="?page=<?= $currentPage+1 ?>&records_per_page=<?= $recordsPerPage ?>&search=<?= urlencode($search) ?>">
                                <button class="px-3 py-1 border rounded bg-blue-900 text-white">Next</button>
                            </a>
                            <?php } ?>
                         </div>
                    </div>
                </div>


            </div>
        </section>

        <!-- Footer -->
        <?php include 'footer.php';?>
    </main>


    <body>

    </body>

</html>