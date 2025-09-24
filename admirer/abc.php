<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Category Listing</title>
    <style>
        .category-content {
            display: none; /* Hide all by default */
        }
        .category-content.active {
            display: block; /* Show only the active one */
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="main-menu">
        <ul>
            <li><a href="#" data-subcategory="tshirts" class="nav-link">T-Shirts</a></li>
            <li><a href="#" data-subcategory="formal-shirts" class="nav-link">Formal Shirts</a></li>
            <li><a href="#" data-subcategory="sweat-shirts" class="nav-link">Sweat Shirts</a></li>
        </ul>
    </div>

    <!-- Sidebar Content -->
    <div class="shop-main-area">
        <div id="tshirts" class="category-content">
            <h2>T-Shirts Listing</h2>
            <p>Here are the products for T-Shirts...</p>
        </div>
        <div id="formal-shirts" class="category-content">
            <h2>Formal Shirts Listing</h2>
            <p>Here are the products for Formal Shirts...</p>
        </div>
        <div id="sweat-shirts" class="category-content">
            <h2>Sweat Shirts Listing</h2>
            <p>Here are the products for Sweat Shirts...</p>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Select all navigation links
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                // Get the subcategory from the clicked link
                const subcategory = this.getAttribute('data-subcategory');

                // Hide all content sections
                document.querySelectorAll('.category-content').forEach(content => {
                    content.classList.remove('active');
                });

                // Show the matching content section
                const targetContent = document.getElementById(subcategory);
                if (targetContent) {
                    targetContent.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
