<?php
declare(strict_types=1);

// Lobo, Hosea Dwayne J.
// WD - 203

include "header.php";

$winterProducts = [
    'Snow Globe' => ['price' => 850.00, 'stock' => 8],
    'Cocoa Mix' => ['price' => 550.00, 'stock' => 20],
    'Holiday Mug' => ['price' => 650.00, 'stock' => 5],
    'Cookies & Milk Set' => ['price' => 280.00, 'stock' => 30],
    'Christmas Lights' => ['price' => 320.00, 'stock' => 15],
    'Santa Hat' => ['price' => 180.00, 'stock' => 25],
    'Gift Wrapping Paper' => ['price' => 95.00, 'stock' => 50],
    'Ornament Set' => ['price' => 420.00, 'stock' => 12]
];

$tax_rate = 12;

function get_reorder_message(int $stock_level): string {
    return ($stock_level < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $quantity): float {
    return $price * $quantity;
}

function get_tax_due(float $price, int $quantity, int $tax_rate = 0): float {
    $total_value = get_total_value($price, $quantity);
    return $total_value * ($tax_rate / 100);
}

$total_stock_value = 0;
$total_tax_due = 0;
$low_stock_count = 0;
$total_items = 0;

foreach ($winterProducts as $data) {
    $total_stock_value += get_total_value($data['price'], $data['stock']);
    $total_tax_due += get_tax_due($data['price'], $data['stock'], $tax_rate);
    if ($data['stock'] < 10) {
        $low_stock_count++;
    }
    $total_items += $data['stock'];
}
?>

<h1>Winter Wonderland Shop</h1>
<h2>Stock Control</h2>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Stock</th>
            <th>Re-order</th>
            <th>Total Value</th>
            <th>Tax Due</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($winterProducts as $product_name => $data): 
            $price = $data['price'];
            $stock = $data['stock'];
            $reorder = get_reorder_message($stock);
            $total_value = get_total_value($price, $stock);
            $tax_due = get_tax_due($price, $stock, $tax_rate);
        ?>
        <tr>
            <td><?php echo $product_name; ?></td>
            <td style="text-align: center;"><?php echo $stock; ?></td>
            <td style="text-align: center;"><?php echo $reorder; ?></td>
            <td style="text-align: right;">P<?php echo number_format($total_value, 2); ?></td>
            <td style="text-align: right;">p<?php echo number_format($tax_due, 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="text-align: center; margin-top: 30px;">
    <a href="home.php" style="margin: 0 10px;">Home</a>
    <a href="products.php" style="margin: 0 10px;">Products</a>
    <a href="stock_monitor.php" style="margin: 0 10px;">Stock</a>
</div>

<?php include "footer.php"; ?>
