<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>Winter Shop</title>
    <link rel="stylesheet" href="css/styles.css?v=1" />
</head>
<body>
    <div class="main-wrap">
        <header class="topbar">
            <div class="top-items">
                <h1>Winter Wonderland Shop</h1>

                <ul class="nav-links">
                    <?php $page = basename($_SERVER['PHP_SELF']); ?>
                    <li><a href="home.php" class="<?php echo ($page=='home.php' ? 'current' : ''); ?>">Home</a></li>
                    <li><a href="products.php" class="<?php echo ($page=='products.php' ? 'current' : ''); ?>">Products</a></li>
                    <li><a href="stock_monitor.php" class="<?php echo ($page=='stock_monitor.php' ? 'current' : ''); ?>">Stock</a></li>
                </ul>
            </div>
        </header>



