
<?php
// Lobo, Hosea Dwayne J.
// WD - 203

include "header.php";

$storeName = "Winter Wonderland Shop";

$products = array(
    array('name' => 'Snow Globe', 'price' => 15, 'stock' => 8, 'cat' => 'decor'),
    array('name' => 'Cocoa Mix', 'price' => 10, 'stock' => 20, 'cat' => 'foodstuffs'),
    array('name' => 'Holiday Mug', 'price' => 12, 'stock' => 5, 'cat' => 'kitchenappliances'),
    array('name' => 'Cookies and Milk', 'price' => 5, 'stock' => 30, 'cat' => 'foodstuffs')
);

$total = 0;
for ($i = 0; $i < count($products); $i++) {
    $total += $products[$i]['stock'];
}

function getPriceType($price) {
    if ($price >= 15) return "Premium";
    else if ($price >= 10) return "Standard";
    else return "Budget";
}

function fixCategory($cat) {
    if ($cat == 'decor') return "Decorations";
    if ($cat == 'foodstuffs') return "Food Items"; 
    if ($cat == 'kitchenappliances') return "Kitchen Stuff";
    return $cat;
}

$cheapItems = 0;
foreach ($products as $p) {
    if ($p['price'] < 12) $cheapItems++;
}
?>

<h1><?php echo $storeName; ?></h1>

<h2>Our Production</h2>
<p>Check out what we have in SALE N STOCK:</p>

<table border="1" cellpadding="5">
<tr>
    <th>Item Name!</th>
    <th>Pricings</th>
    <th>Stockings</th>
    <th>Types</th>
    <th>Category</th>
</tr>

<?php foreach ($products as $item): ?>
<tr>
    <td><?php echo $item['name']; ?></td>
    <td>$<?php echo $item['price']; ?></td>
    <td><?php echo $item['stock']; ?></td>
    <td><?php echo getPriceType($item['price']); ?></td>
    <td><?php echo fixCategory($item['cat']); ?></td>
</tr>
<?php endforeach; ?>

</table>

<p>OUR Budget items!: <?php echo $cheapItems; ?></p>
<p>Total in stockings!: <?php echo $total; ?></p>

<button>Buy Now Now Nowww!</button>

<?php include "footer.php"; ?>



