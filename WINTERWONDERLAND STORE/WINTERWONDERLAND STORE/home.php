<?php
include "header.php";

$siteTitle = "Winter Wonderland Shop";
$subTag = "Your Christmas Paradise Awaits!!! Ho! HO! HO!!!";

$openHr = 9;
$closeHr = 21;

$nowHr = (int) date("G");
$isOpen = ($nowHr >= $openHr && $nowHr < $closeHr);

if ($nowHr < $openHr) {
    $hrsNote = "Good morning! We’ll open at {$openHr}:00 AM.";
} elseif ($nowHr >= $closeHr) {
    $hrsNote = "Closed for today. Drop by tomorrow at {$openHr}:00 AM.";
} else {
    $hrsNote = "We’re open! Closing at {$closeHr}:00 PM.";
}

$storeLabel = $isOpen ? "Open Now" : "Closed";

$cats = [
    "Decorations",
    "Food & Drink",
    "Gifts",
    "Clothing",
    "Accessories"
];

$featuredList = [
    "Decorations" => "LED Christmas Lights",
    "Food & Drink" => "Holiday Cocoa",
    "Gifts" => "Glass Snow Globe",
    "Clothing" => "Santa Hat Classic",
    "Accessories" => "Ceramic Holiday Mug"
];

$budgetStuff = [
    "Decorations" => "Mini Ornament Pack",
    "Food & Drink" => "Cookie Sampler",
    "Gifts" => "Gift Wrap Set",
    "Clothing" => "Winter Socks",
    "Accessories" => "Table Coasters"
];

$weekdayNum = date("N");
$dealToday = ($weekdayNum == 6 || $weekdayNum == 7)
    ? "Weekend Deal: Free gift wrap on all items!"
    : "Midweek Special: 20% off decorations";

$welcomeMsg = "Merry Christmas! Merry Christmas! Merry Christmas!";
?>

<section class="hero-section">
    <h1><?= $siteTitle ?></h1>
    <p class="hero-sub"><?= $subTag ?></p>
</section>

<section class="card">
    <div class="status-row">
        <span class="status-badge <?= $isOpen ? 'open' : 'closed' ?>">
            <?= $storeLabel ?>
        </span>
        <span class="status-text"><?= $hrsNote ?></span>
    </div>

    <div class="deal-box">
        <h3>TODAY'S DEAL</h3>
        <p class="deal-text"><?= $dealToday ?></p>
    </div>

    <div class="welcome"><?= $welcomeMsg ?></div>
</section>

<section class="card">
    <h2>Categories We Carry</h2>
    <div class="cat-row">
        <?php foreach ($cats as $c): ?>
            <div class="category-pill"><?= $c ?></div>
        <?php endforeach; ?>
    </div>
</section>

<section class="card">
    <h2>Our Top Picks for Christmas 2025</h2>
    <p class="desc">Some favorites picked by the team.</p>

    <table>
        <thead>
        <tr>
            <th>Category</th>
            <th>Premium</th>
            <th>Budget</th>
            <th>Price Range</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($cats as $c):
            $pItem = $featuredList[$c] ?? '';
            $bItem = $budgetStuff[$c] ?? '';

            switch ($c) {
                case "Decorations":   $clr = "#b71c1c"; $p = "₱500–₱5,000"; break;
                case "Food & Drink":  $clr = "#1b5e20"; $p = "₱200–₱3,000"; break;
                case "Gifts":         $clr = "#0d47a1"; $p = "₱100–₱10,000"; break;
                case "Clothing":      $clr = "#ef6c00"; $p = "₱300–₱2,500"; break;
                default:              $clr = "#6a1b9a"; $p = "₱250–₱1,800";
            }
        ?>
            <tr>
                <td><strong style="color:<?= $clr ?>"><?= $c ?></strong></td>
                <td><?= $pItem ?></td>
                <td><?= $bItem ?></td>
                <td><span class="price-tag" style="color:<?= $clr ?>;border-color:<?= $clr ?>;"><?= $p ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php

$stockCount = 7;
if ($stockCount == 0) {
    $stkMsg = "Out of stock";
    $stkClr = "#d32f2f";
} elseif ($stockCount < 3) {
    $stkMsg = "Only {$stockCount} left!";
    $stkClr = "#e65100";
} elseif ($stockCount < 6) {
    $stkMsg = "Limited supply ({$stockCount})";
    $stkClr = "#f9a825";
} else {
    $stkMsg = "Available for delivery";
    $stkClr = "#333";
}
?>

<section class="stock-box" style="--stock-color: <?= $stkClr ?>;">
    <p class="stock-msg" style="color:<?= $stkClr ?>"><?= $stkMsg ?></p>

    <?php if ($stockCount < 3 && $stockCount > 0): ?>
        <button class="shop-btn">🔔 Notify me</button>
    <?php endif; ?>
</section>

<section class="restock-box">
    <p><strong>New arrivals weekly.</strong> Next batch: <span class="highlight">in 3 days stay tuned!</span></p>
</section>

<?php include "footer.php"; ?>

