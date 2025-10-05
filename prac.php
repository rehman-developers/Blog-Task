<?php
session_start();
include 'conn.php';

// Agar user login nahi hai to login page par redirect
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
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



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage News</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex h-screen">

<?php include 'sidebar.php'; ?>

<main class="flex-1 overflow-y-auto">
<?php include 'header.php'; ?>

<section class="bg-gray-100 flex justify-center items-center min-h-screen">
<div class="bg-white shadow-md rounded-lg p-6 w-full m-4">

    <!-- Add News Button -->
    <div class="mb-4">
        <a href="addnews.php" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-md shadow">
            + Add News
        </a>
    </div>
   <div class="flex items-center justify-between">
      <!-- Records Per Page Dropdown -->
    <form method="GET" class="mb-4">
        <label>Records per page:</label>
        <select name="records_per_page" onchange="this.form.submit()"
                class="border border-gray-300 rounded-md px-3 py-2">
            <option value="5"  <?= $recordsPerPage==5  ? 'selected':'' ?>>5</option>
            <option value="10" <?= $recordsPerPage==10 ? 'selected':'' ?>>10</option>
            <option value="20" <?= $recordsPerPage==20 ? 'selected':'' ?>>20</option>
        </select>
        <?php if (!empty($search)) { ?>
            <input type="hidden" name="search" value="<?php $search ?>">
        <?php } ?>
    </form>
    <!-- Search Form -->
    <form method="GET" class="mb-4 flex space-x-2">
        <input type="text" name="search" value="<?php $search?>"
               placeholder="Search by title or content"
               class="border border-gray-300 rounded-md px-3 py-2 w-1/2">
        <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-md">Search</button>
        <?php if (!empty($search)) { ?>
            <a href="?records_per_page=<?= $recordsPerPage ?>"
               class="bg-gray-500 text-white px-4 py-2 rounded-md">Clear</a>
        <?php } ?>
    </form>
   </div>
                       

    <!-- Table -->
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">ID</th>
                <th class="border p-2">Title</th>
                <th class="border p-2">Slug</th>
                <th class="border p-2">Image</th>
                <th class="border p-2">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td class="border p-2"><?= htmlspecialchars($row['id']) ?></td>
                    <td class="border p-2"><?= htmlspecialchars($row['title']) ?></td>
                    <td class="border p-2"><?= htmlspecialchars($row['slug']) ?></td>
                    <td class="border p-2">
                        <?php if ($row['image']) { ?>
                            <img src="NewsImg/<?= htmlspecialchars($row['image']) ?>" class="h-16 w-16 object-cover">
                        <?php } ?>
                    </td>
                    <td class="border p-2"><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="5" class="text-center p-2">No records found.</td></tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php if ($totalRecords > 0) { ?>
        <div class="flex justify-between mt-4">
            <div>
                Showing <?= $offset + 1 ?> to <?= min($offset + $recordsPerPage, $totalRecords) ?> of <?= $totalRecords ?> records
            </div>
            <div class="flex space-x-2">
                <?php if ($currentPage > 1) { ?>
                    <a href="?page=<?= $currentPage-1 ?>&records_per_page=<?= $recordsPerPage ?>&search=<?= urlencode($search) ?>"
                       class="bg-blue-900 text-white px-4 py-2 rounded-md">Previous</a>
                <?php } ?>
                <?php if ($currentPage < $totalPages) { ?>
                    <a href="?page=<?= $currentPage+1 ?>&records_per_page=<?= $recordsPerPage ?>&search=<?= urlencode($search) ?>"
                       class="bg-blue-900 text-white px-4 py-2 rounded-md">Next</a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>

</div>
</section>

<?php include 'footer.php'; ?>
</main>
</body>
</html>