<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home | Sysfoc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="bg-gray-100">
    <!-- Navbar -->
    <header class="bg-blue-900 text-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Logo -->
            <div class="text-3xl font-extrabold font-serif tracking-wide">
                BLOG
            </div>

            <!-- Search + Buttons -->
            <div class="flex items-center">
                <!-- Search -->
                <div class="relative space-x-3">
                    <input type="text" placeholder="Search..."
                        class="pl-10 pr-4 py-2 bg-white rounded-lg text-black focus:outline-none" />
                    <span class="absolute left-0.5 top-2 text-blue-900">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <!-- Login Button -->
                    <a href="login.php" class="bg-gray-100 text-black px-4 py-2 rounded-lg hover:bg-gray-200">
                        Login
                    </a>

                    <!-- Dark/Light Toggle -->
                    <span class="  top-2.5 text-white">
                        <i class="fa-solid fa-moon"></i>
                    </span>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <nav class="border-t border-gray-300">
            <ul class="flex justify-center space-x-8 py-3 font-medium">
                <li><a href="#" class="hover:text-gray-300">Technology</a></li>
                <li><a href="#" class="hover:text-gray-300">Personal & Diary </a></li>
                <li><a href="#" class="hover:text-gray-300">Health & Fitness</a></li>
                <li><a href="#" class="hover:text-gray-300">Travel</a></li>
                <li><a href="#" class="hover:text-gray-300">Entertainment & Movies</a></li>
                <li><a href="#" class="hover:text-gray-300">News</a></li>
            </ul>
        </nav>
    </header>

    <main class="pt-6 pb-20">
        <section class="max-w-6xl mx-auto px-4 py-8">
            <!-- Blog Card -->
            <div class=" bg-white rounded-lg overflow-hidden grid grid-cols-1 md:grid-cols-2">
                <!-- Image -->
                <div>
                    <img src="https://demo90.sysfoc.com/storage/blogpostimages/upcoming-blockbusters-you-cant-miss-1756193489.jpg"
                        alt="Blog Image" class="rounded-lg w-full h-full object-cover" />
                </div>
                <!-- Content -->
                <div class="flex flex-col justify-center p-6">
                    <h2 class="text-2xl font-bold mb-2">Upcoming Blockbusters You Can’t Miss</h2>
                    <p class="text-gray-600 mb-4">
                        Check out the most anticipated blockbuster movies of 2025. Action, drama, and adventure films
                        that
                        will
                        dominate cinemas...
                    </p>
                    <div class="flex items-center text-gray-500 text-sm gap-4 mb-3">
                        <span> admin</span>
                        <span> 2 weeks ago</span>
                        <span> 20 views</span>
                    </div>
                    <button class="bg-blue-900 text-white px-4 py-2 rounded-md hover:bg-blue-900 w-fit">
                        Entertainment & Movies
                    </button>
                </div>
            </div>
        </section>
        <section class="max-w-6xl mx-auto px-4 py-8">
            <!-- Latest Posts Section -->
            <div class=" mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Left (Posts Grid) -->
                <div class="md:col-span-2">
                    <h2 class="text-2xl font-bold mb-6">Latest Posts</h2>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <!-- Post Card 1 -->
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <img src="https://demo90.sysfoc.com/storage/blogpostimages/best-underrated-tv-series-1756193456.jpg"
                                alt="Post" class="w-full h-70 object-cover" width="1200" height="630">
                            <div class="p-4">
                                <span class="bg-blue-900 text-white text-xs px-3 py-1 rounded-md">Entertainment &
                                    Movies</span>
                                <h3 class="mt-3 font-bold text-lg">Top Underrated TV Series Worth Binge-Watching</h3>
                                <div class="flex items-center text-gray-500 text-sm gap-4 mt-2">
                                    <span> admin</span>
                                    <span> Aug 26</span>
                                    <span> 6 views</span>
                                </div>
                            </div>
                        </div>

                        <!-- Post Card 2 -->
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <img src="https://demo90.sysfoc.com/storage/blogpostimages/top-travel-gadgets-2025-essentials-for-every-traveler-1756193384.jpg"
                                alt="Post" class="w-full h-70 object-cover" width="1200" height="630">
                            <div class="p-6">
                                <span class="bg-blue-900 text-white text-xs px-3 py-1 rounded-md">Travel</span>
                                <h3 class="mt-3 font-bold text-lg">Best Travel Gadgets You Need in 2025</h3>
                                <div class="flex items-center text-gray-500 text-sm gap-4 mt-2">
                                    <span> admin</span>
                                    <span> Aug 26</span>
                                    <span> 2 views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category (Sidebar) -->
                <div class="bg-white rounded-lg p-6">

                    <h3 class="text-2xl font-bold mb-6">Browse by Category</h3>
                    <div class="border-t-4 border-blue-900 rounded-t-3xl left-0 w-full overflow-y-auto">
                        <!-- Item -->
                        <div
                            class="flex items-center justify-between p-2 border rounded-t-lg hover:bg-blue-800 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl border-8 border-blue-900 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Entertainment & Movies</p>
                                    <p class="text-sm text-gray-500">3 articles</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div
                            class="flex items-center justify-between p-2 border-x border-b hover:bg-blue-800 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl border-8 border-blue-900 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Travel</p>
                                    <p class="text-sm text-gray-500">3 articles</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div
                            class="flex items-center justify-between p-2 border-x border-b hover:bg-blue-800 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl border-8 border-blue-900 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Health & Fitness</p>
                                    <p class="text-sm text-gray-500">3 articles</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div
                            class="flex items-center justify-between p-2 border-x border-b hover:bg-blue-800 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl border-8 border-blue-900 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Lifestyle</p>
                                    <p class="text-sm text-gray-500">3 articles</p>
                                </div>
                            </div>
                        </div>

                        <!-- Item with Dropdown Icon -->
                        <div class="flex items-center justify-between p-2 border-x hover:bg-blue-800 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl border-8 border-blue-900 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Personal & Diary</p>
                                    <p class="text-sm text-gray-500">3 articles</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <!-- Item -->
                        <div
                            class="flex items-center justify-between p-2 border rounded-b-lg hover:bg-blue-800 cursor-pointer">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-xl border-8 border-blue-900 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-white"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Technology</p>
                                    <p class="text-sm text-gray-500">3 articles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto px-4 py-8">
            <!-- Popular Posts Section -->
            <div class=" mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold">Popular Posts</h2>
                    <div class="flex items-center gap-3">
                        <!-- Top Viewed Button -->
                        <button class="bg-blue-900 text-white px-4 py-1 rounded-full text-sm">
                            Top Viewed
                        </button>
                        <!-- Left Arrow Button -->
                        <button
                            class="bg-blue-900 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg">
                            &lt;
                        </button>
                        <!-- Right Arrow Button -->
                        <button
                            class="bg-blue-300 text-white w-10 h-10 rounded-full flex items-center justify-center text-lg">
                            &gt;
                        </button>
                    </div>
                </div>

                <!-- Cards Grid -->
                <div class="grid md:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/upcoming-blockbusters-you-cant-miss-1756193489.jpg"
                            alt="Post" class="w-full h-70 object-cover">
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                                <span class="bg-blue-900 text-white text-xs px-3 py-1 rounded-md">Entertainment &
                                    Movies</span>
                                <span>2 min read</span>
                            </div>
                            <h3 class="font-bold text-lg mb-3">Upcoming Blockbusters You Can’t Miss</h3>
                            <div class="flex items-center text-gray-500 text-sm gap-4">
                                <span class="flex items-center gap-1"> admin</span>
                                <span class="flex items-center gap-1"> Aug 26</span>
                                <span class="flex items-center gap-1"> 20 views</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/top-10-must-watch-movies-of-2025-online-1756185006.png"
                            alt="Post" class="w-full h-70 object-cover">
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                                <span class="bg-blue-900 text-white text-xs px-3 py-1 rounded-md">Entertainment &
                                    Movies</span>
                                <span>1 min read</span>
                            </div>
                            <h3 class="font-bold text-lg mb-3">Top 10 Must-Watch Movies of 2025 Online</h3>
                            <div class="flex items-center text-gray-500 text-sm gap-4">
                                <span class="flex items-center gap-1"> admin</span>
                                <span class="flex items-center gap-1"> Aug 19</span>
                                <span class="flex items-center gap-1"> 18 views</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/7-simple-habits-1756191509.jpg"
                            alt="Post" class="w-full h-70 object-cover">
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                                <span class="bg-blue-900 text-white text-xs px-3 py-1 rounded-md">Lifestyle</span>
                                <span>2 min read</span>
                            </div>
                            <h3 class="font-bold text-lg mb-3">7 Simple Habits That Can Transform Your Health</h3>
                            <div class="flex items-center text-gray-500 text-sm gap-4">
                                <span class="flex items-center gap-1"> admin</span>
                                <span class="flex items-center gap-1"> Aug 26</span>
                                <span class="flex items-center gap-1"> 16 views</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="max-w-6xl mx-auto px-4 py-8">
            <!-- Section Title -->
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Technology</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 bg-white rounded-2xl">
                <!-- Left: Featured Post -->
                <article class=" overflow-hidden">
                    <div class="relative rounded-2xl p-4">
                        <span class="absolute top-5 left-5 bg-blue-900 text-white text-xs px-3 py-1 rounded-md">
                            Technology
                        </span>
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/5g-is-transforming-1756183192.jpg"
                            alt="Featured Post" class="rounded-lg w-full">
                    </div>
                    <div class="p-6">
                        <!-- Meta info -->
                        <div class="flex items-center text-sm text-gray-500 space-x-3 mb-3">
                            <span class="flex items-center gap-1">
                                <i class="fas fa-user"></i> admin
                            </span>
                            <span>•</span>
                            <span>August 26, 2025</span>
                            <span>•</span>
                            <span>0 Views</span>
                        </div>

                        <!-- Title -->
                        <h2 class="text-xl font-bold mb-2">
                            How Journaling Helped Me: Clarity, Growth, and Peace
                        </h2>

                        <!-- Description -->
                        <p class="text-gray-600">
                            Discover how journaling transformed my mindset, reduced stress, and boosted self-growth.
                            Learn the basics of maintaining a diary and its long-term mental benefits...
                        </p>
                    </div>
                </article>



                <!-- Right: Small Post List -->
                <div class="space-y-4 my-4">
                    <!-- Post Item -->
                    <div class="flex gap-4  ">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/ai-vs-human-creativity-1756183121.png"
                            alt="Post" class="w-28 h-20 object-cover rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800 leading-snug">
                                AI vs Human Creativity: Can Technology Truly Compete?
                            </h4>
                            <div class="text-sm text-gray-500 mt-1">
                                <span>admin</span> • <span>August 26, 2025</span> • <span>0 Views</span>
                            </div>
                        </div>
                    </div>

                    <!-- Post Item -->
                    <div class="flex gap-4 ">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/best-laptops-1756183451.png"
                            alt="Post" class="w-28 h-20 object-cover rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800 leading-snug">
                                Best Laptops Under $1000 in 2025 Worth Buying
                            </h4>
                            <div class="text-sm text-gray-500 mt-1">
                                <span>admin</span> • <span>August 26, 2025</span> • <span>4 Views</span>
                            </div>
                        </div>
                    </div>

                    <!-- Post Item -->
                    <div class="flex gap-4 ">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/smart-homes-101-a-beginners-guide-to-home-automation-1756183427.jpg"
                            alt="Post" class="w-28 h-20 object-cover rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800 leading-snug">
                                Smart Homes 101: A Beginner’s Guide to Home Automation
                            </h4>
                            <div class="text-sm text-gray-500 mt-1">
                                <span>admin</span> • <span>August 26, 2025</span> • <span>2 Views</span>
                            </div>
                        </div>
                    </div>

                    <!-- Post Item -->
                    <div class="flex gap-4 ">
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/top-10-technology-trends-to-watch-closely-in-2025-1756183035.png"
                            alt="Post" class="w-28 h-20 object-cover rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-800 leading-snug">
                                Top 10 Technology Trends to Watch Closely in 2025
                            </h4>
                            <div class="text-sm text-gray-500 mt-1">
                                <span>admin</span> • <span>August 26, 2025</span> • <span>204 Views</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="max-w-6xl mx-auto px-4 py-8">
            <!-- Section Title -->
            <h1 class="text-3xl font-bold mb-6">Personal & Diary</h1>

            <!-- Grid of Two Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white rounded-2xl p-4">

                <!-- Card 1 -->
                <article class=" rounded-2xl overflow-hidden">
                    <div class="relative">
                        <span class="absolute top-3 left-3 bg-blue-900 text-white text-xs px-3 py-1 rounded-md">
                            Personal & Diary
                        </span>
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/how-journaling-helped-me-1756184332.jpg"
                            alt="Diary" class="w-full h-64 object-cover">
                    </div>
                    <div class="p-6">
                        <!-- Meta info -->
                        <div class="flex items-center text-sm text-gray-500 space-x-3 mb-3">
                            <span class="flex items-center gap-1">
                                <i class="fas fa-user"></i> admin
                            </span>
                            <span>•</span>
                            <span>August 26, 2025</span>
                            <span>•</span>
                            <span>0 Views</span>
                        </div>

                        <!-- Title -->
                        <h2 class="text-xl font-bold mb-2">
                            How Journaling Helped Me: Clarity, Growth, and Peace
                        </h2>

                        <!-- Description -->
                        <p class="text-gray-600">
                            Discover how journaling transformed my mindset, reduced stress, and boosted self-growth.
                            Learn the basics of maintaining a diary and its long-term mental benefits...
                        </p>
                    </div>

                    <!-- Right Column -->
                    <hr class="border-t border-gray-300 p-4">
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-x-5">
                        <div class="flex gap-4 ">
                            <img src="https://demo90.sysfoc.com/storage/blogpostimages/why-i-started-a-personal-blog-1756184444.jpg"
                                alt="Post" class="w-28 h-20 object-cover rounded-lg" />
                            <div>
                                <h4 class="font-semibold text-gray-800 leading-snug">
                                    AI vs Human Creativity: Can Technology Truly Compete?
                                </h4>
                                <div class="text-sm text-gray-500 mt-1">
                                    <span>admin</span> • <span>August 26, 2025</span> • <span>0 Views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Card 2 -->
                <article class="rounded-2xl overflow-hidden">
                    <div class="relative">
                        <span class="absolute top-3 left-3 bg-blue-900 text-white text-xs px-3 py-1 rounded-md">
                            Personal & Diary
                        </span>
                        <img src="https://demo90.sysfoc.com/storage/blogpostimages/my-goals-for-the-next-6-months-1756184470.png"
                            alt="Goals" class="w-full h-64 object-cover">
                    </div>
                    <div class="p-6">
                        <!-- Meta info -->
                        <div class="flex items-center text-sm text-gray-500 space-x-3 mb-3">
                            <span class="flex items-center gap-1">
                                <i class="fas fa-user"></i> admin
                            </span>
                            <span>•</span>
                            <span>August 26, 2025</span>
                            <span>•</span>
                            <span>26 Views</span>
                        </div>

                        <!-- Title -->
                        <h2 class="text-xl font-bold mb-2">
                            My Goals for the Next 6 Months: Planning for Success
                        </h2>

                        <!-- Description -->
                        <p class="text-gray-600">
                            Discover my next 6-month goals focused on growth, discipline, and success. Explore how
                            goal-setting can transform productivity and lead to better results in life and work...
                        </p>
                    </div>
                </article>


            </div>
        </section>

        <section>
            <!-- Popular Posts Section -->
            <div class="max-w-6xl mx-auto px-4 py-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold">Latest News</h2>
                </div>

                <!-- Cards Grid -->
                <div class="grid md:grid-cols-3 gap-4">

                    <!-- Card 1 -->
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        <div class="relative">
                            <span class="absolute top-3 left-3 bg-blue-900 text-white text-xs px-3 py-1 rounded-md">
                                News
                            </span>
                            <img src="https://demo90.sysfoc.com/storage/news_images/heavy-rain-causes-flooding-in-major-city-streets-1756205961.jpg"
                                alt="Post" class="w-full h-70 object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                                <span class="flex items-center gap-1">
                                    admin
                                </span>
                                <span>•</span>
                                <span>August 26, 2025</span>
                            </div>
                            <h3 class="font-bold text-lg mb-3 hover:text-blue-900">Heavy Rain Causes Flooding in Major
                                City Streets</h3>
                            <p class="flex items-center text-gray-500 text-sm gap-4 "> Discover my
                                next 6-month goals
                                focused on growth, discipline , productivity and lead to better results in life and
                                work...</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        <div class="relative">
                            <span class="absolute top-3 left-3 bg-blue-900 text-white text-xs px-3 py-1 rounded-md">
                                News
                            </span>
                            <img src="https://demo90.sysfoc.com/storage/news_images/experts-share-tips-for-maintaining-mental-health-in-2025-1756203373.jpg"
                                alt="Post" class="w-full h-70 object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                                <span class="flex items-center gap-1">
                                    admin
                                </span>
                                <span>•</span>
                                <span>August 26, 2025</span>
                            </div>
                            <h3 class="font-bold text-lg mb-3 hover:text-blue-900">Top 10 Must-Watch Movies of 2025
                                Online</h3>
                            <p class="flex items-center text-gray-500 text-sm gap-4"> Discover my next 6-month goals
                                focused on growth, discipline , productivity and lead to better results in life and
                                work...</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        <div class="relative">
                            <span class="absolute top-3 left-3 bg-blue-900 text-white text-xs px-3 py-1 rounded-md">
                                News
                            </span>
                            <img src="https://demo90.sysfoc.com/storage/news_images/new-smartphone-release-brings-advanced-camera-features-1756203300.jpg"
                                alt="Post" class="w-full h-70 object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-sm text-gray-500 mb-2">
                                <span class="flex items-center gap-1">
                                    admin
                                </span>
                                <span class="">•</span>
                                <span>August 26, 2025</span>
                            </div>
                            <h3 class="font-bold text-lg mb-3 hover:text-blue-900">7 Simple Habits That Can Transform
                                Your Health</h3>
                            <p class="flex items-center text-gray-500 text-sm gap-4"> Discover my next 6-month goals
                                focused on growth, discipline , productivity and lead to better results in life and
                                work...</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="border-2 border-black max-w-6xl mx-auto">
            <div class="text-center my-12 p-4">
                <!-- Heading -->
                <h2 class="text-3xl font-bold mb-3">Subscribe To Our Newsletter</h2>
                <!-- Description -->
                <p class="text-gray-600 max-w-2xl mx-auto mb-6">
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Amet aut ab voluptatem odio illum.
                    Nobis, consequatur asperiores minima aperiam corrupti dolore illum deserunt adipisci!
                </p>
                <!-- Form -->
                <form class="flex flex-col sm:flex-row justify-center items-center gap-3 max-w-md mx-auto">
                    <input type="email" placeholder="Email" required
                        class="w-full sm:flex-1 px-4 py-2 border-2 border-black rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit" class="px-6 py-2 bg-blue-900 text-white font-medium rounded-md transition">
                        Submit
                    </button>
                </form>
            </div>
        </section>

    </main>
    <!-- Fixed Footer -->
    <footer class="bg-gray-100 border-t-4 border-blue-900 rounded-t-3xl left-0 w-full">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center">
            <!-- Links -->
            <nav class="flex flex-wrap justify-center gap-6 text-xs md:text-sm font-medium text-gray-800">
                <a href="#" class="hover:text-blue-850">ABOUT</a>
                <a href="#" class="hover:text-blue-850">CONTACT</a>
                <a href="#" class="hover:text-blue-850">TERMS & CONDITIONS</a>
                <a href="#" class="hover:text-blue-850">PRIVACY POLICY</a>
                <a href="#" class="hover:text-blue-850">FAQS</a>
                <a href="#" class="hover:text-blue-850">TESTIMONIALS</a>
            </nav>


            <!-- Social icons -->
            <div class="mt-4 flex justify-center gap-6 text-gray-900">
                <a href="#" aria-label="facebook" class="hover:text-blue-900"><i
                        class="fab fa-facebook-f text-lg md:text-xl"></i></a>
                <a href="#" aria-label="instagram" class="hover:text-blue-900"><i
                        class="fab fa-instagram text-lg md:text-xl"></i></a>
                <a href="#" aria-label="x" class="hover:text-blue-900"><i
                        class="fab fa-x-twitter text-lg md:text-xl"></i></a>
                <a href="#" aria-label="linkedin" class="hover:text-blue-900"><i
                        class="fab fa-linkedin-in text-lg md:text-xl"></i></a>
                <a href="#" aria-label="pinterest" class="hover:text-blue-900"><i
                        class="fab fa-pinterest-p text-lg md:text-xl"></i></a>
            </div>


            <!-- Copyright -->
            <p class="mt-4 text-xs md:text-sm text-gray-700">
                Copyright © 2025. Powered By <span class="font-bold">Sysfoc</span>.
            </p>
        </div>
    </footer>
</body>

</html>