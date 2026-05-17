<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Eszközök listája</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('style.css')); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon">
</head>
<body>
    <header>
        <img src="<?php echo e(asset('logo.png')); ?>" alt="logo"> 
        <nav>
            <ul>
                <li><a href="<?php echo e(route('categories.index')); ?>">Kategóriák</a></li>
                <li><a href="<?php echo e(route('categories.create')); ?>">Új kategória</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <footer></footer>
</body>
</html><?php /**PATH C:\Users\Admin\Desktop\Suli\Laravel\resources\views/layout.blade.php ENDPATH**/ ?>