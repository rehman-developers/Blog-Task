<!-- Top Bar -->
<header class="flex justify-between items-center bg-white px-6 py-4 shadow">
   <a href="index.php">
     <button class="bg-blue-900 text-white px-4 py-2 rounded-md flex items-center gap-2">
        <i data-lucide="globe" class="w-5 h-5"></i> Visit Site
    </button>
   </a>

    <div class="flex items-center">
        <button class="bg-blue-900 text-white px-4 py-2 rounded-md flex items-center gap-2">
            Howdy,
            <?php echo $name; ?> <i data-lucide="user" class="w-5 h-5"></i>
        </button>
    </div>
</header>

<script>
    lucide.createIcons();
</script>
