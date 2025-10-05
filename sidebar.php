<!-- Sidebar -->
<aside class="w-64 bg-blue-900 text-white min-h-screen flex flex-col flex-shrink-0">
    <nav class="flex-1 space-y-2 overflow-y-auto">
        <!-- Dashboard -->
        <nav class="flex-1">
            <a href="dashboard.php">
            <div class="p-6 text-5xl font-bold italic text-center">BLOG</div></a>
            <ul class="space-y-1 rounded-lg">
                <div class="border-y border-blue-800">
                    <li class="flex items-center gap-2 p-4 hover:bg-blue-800 rounded">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Dashboard</span>
                    </li>
                </div>
                <div class="p-3">Main Menu</div>
                <!-- Authentication (Dropdown) -->
                <li class="group">
                    <button onclick="toggleDropdown('authMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded">
                        <div class="flex items-center gap-2">
                            <i data-lucide="fingerprint" class="w-5 h-5"></i>
                            <span>Authentication</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="authMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <a href="adduser.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add User</li>
                        </a>
                        <a href="userlist.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">User List</li>
                        </a>
                        <a href="edituser.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Edit Profile</li>
                        </a>
                    </ul>
                </li>
                <!-- News Management (Dropdown) -->
                <li class="group">
                    <button onclick="toggleDropdown('newsMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded">
                        <div class="flex items-center gap-2">
                            <i data-lucide="newspaper" class="w-5 h-5"></i>
                            <span>News Management</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="newsMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <a href="managenews.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage News</li>
                        </a>
                        <a href="addnews.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add New News</li>
                        </a>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('blogMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                            <span>Blogs Management</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="blogMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <a href="manageblog.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage Blog</li>
                        </a>
                        <a href="addblog.php">
                            <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add New Blog</li>
                        </a>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('category')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="folder" class="w-5 h-5"></i>
                            <span>Categories</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="category" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage Category</li>
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add New Category</li>
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add Sub Category</li>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('commMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="message-circle" class="w-5 h-5"></i>
                            <span>Comments</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="commMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage Comments</li>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('faqMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="help-circle" class="w-5 h-5"></i>
                            <span>FAQs Management</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="faqMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage FAQs</li>
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add New FAQ</li>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('contMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="book" class="w-5 h-5"></i>
                            <span>Contacts Directory</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="contMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage Contacts</li>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('testMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="star" class="w-5 h-5"></i>
                            <span>Testimonials</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="testMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Manage Testimonials</li>
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Add New Testimonial</li>
                    </ul>
                </li>
                <li class="group">
                    <button onclick="toggleDropdown('pageMenu')"
                        class="flex items-center justify-between w-full p-4 hover:bg-blue-800 rounded-l-lg">
                        <div class="flex items-center gap-2">
                            <i data-lucide="file" class="w-5 h-5"></i>
                            <span>Page Management</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <ul id="pageMenu" class="bg-white hidden ml-8 py-3 px-2 space-y-1 rounded-lg text-blue-900">
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">About Us</li>
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Privacy Policy</li>
                        <li class="p-2 rounded hover:bg-blue-800 hover:text-white">Terms And Conditions</li>
                    </ul>
                </li>
                <!-- <li class="flex items-center gap-2 p-4 hover:bg-blue-800 rounded">
                        <i data-lucide="file" class="w-5 h-5"></i>
                        <span>Page Management</span>
                    </li> -->
                <li class="flex items-center gap-2 p-4 hover:bg-blue-800 rounded">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span>Site Settings</span>
                </li>
                <li class="flex items-center gap-2 p-4 hover:bg-blue-800 rounded">
                    <i data-lucide="share-2" class="w-5 h-5"></i>
                    <span>Social Media Handling</span>
                </li>
                <li class="flex items-center gap-2 p-4 hover:bg-blue-800 rounded">
                    <i data-lucide="cookie" class="w-5 h-5"></i>
                    <span>Cookies Management</span>
                </li>
                <li class="flex items-center gap-2 p-4 hover:bg-blue-800 rounded">
                    <i data-lucide="map" class="w-5 h-5"></i>
                    <span>Sitemap Management</span>
                </li>
            </ul>
        </nav>
        <!-- Logout -->
        <a href="logout.php">
            <div class=" border-t border-blue-800">
                <div class="py-2">
                    <button class="flex items-center gap-2 w-full p-4 hover:bg-blue-800 rounded">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        Logout
                    </button>
                </div>
            </div>
        </a>
</aside>

<script>
    lucide.createIcons();

    // Dropdown toggle function
    function toggleDropdown(id) {
        const menu = document.getElementById(id);
        menu.classList.toggle('hidden');
    }
</script>