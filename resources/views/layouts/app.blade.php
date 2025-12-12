<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Welcome'; ?> - Anna</title>
    <link rel="stylesheet" href="/website/public/css/app.css">
</head>
<body>
    
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1><a href="/">Anna</a></h1>
            </div>
            <ul class="nav-links">
                 <li><a href="/website/public/" class="<?php echo Route::currentRouteName() == 'home' ? 'active' : ''; ?>">Home</a></li>
                 <li><a href="/website/public/products" class="<?php echo Route::currentRouteName() == 'products' ? 'active' : ''; ?>">Products & Services</a></li>
                 <li><a href="/website/public/about" class="<?php echo Route::currentRouteName() == 'about' ? 'active' : ''; ?>">About Us</a></li>
                 <li><a href="/website/public/contact" class="<?php echo Route::currentRouteName() == 'contact' ? 'active' : ''; ?>">Contact Us</a></li>
            </ul>
        </div>
    </nav>

    
    <main class="main-content">
        <?php echo isset($content) ? $content : ''; ?>
    </main>

    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Anna. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?php echo asset('js/app.js'); ?>"></script>
</body>
</html>

