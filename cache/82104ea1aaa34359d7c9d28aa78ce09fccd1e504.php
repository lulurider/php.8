<!DOCTYPE html>
<html>
<head>
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets/app.css" />
</head>
<body>
    <div class="container">
        <header class="header">
            <h2 class="title">Simple Employee CRUD</h2>
        </header>
        <main class="card">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
        <footer class="footer">
            <small>MVC + Blade Workshop</small>
        </footer>
    </div>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/weeks/app/views/layout.blade.php ENDPATH**/ ?>