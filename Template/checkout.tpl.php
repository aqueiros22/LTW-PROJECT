<?php 
function checkout($items) { 
    $totalPrice = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="checkout-container">
        <h2 class="checkout-title">Checkout</h2>
        <table class="checkout-table">
            <tr>
                <th>Item ID</th>
                <th>Category</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Size</th>
                <th>Price</th>
                <th>Description</th>
                <th>Seller ID</th>
            </tr>
            <?php foreach ($items as $item) { 
                $totalPrice += $item['price'];
            ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo $item['category']; ?></td>
                <td><?php echo $item['brand']; ?></td>
                <td><?php echo $item['model']; ?></td>
                <td><?php echo $item['size']; ?></td>
                <td>$<?php echo $item['price']; ?></td>
                <td><?php echo $item['description']; ?></td>
                <td><?php echo $item['seller']; ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td colspan="5" class="checkout-total-label">Total:</td>
                <td class="checkout-total-price">$<?php echo $totalPrice; ?></td>
            </tr>
        </table>
        <form action="../actions/action_buy_item.php" method="POST" class="checkout-form">
            <input type="number" name="itemID" class="checkout-input" placeholder="Item ID" required>
            <input type="card" name="card" class="checkout-input" placeholder="Card Number">
            <input type="text" name="address" class="checkout-input" placeholder="Address">
            <button type="submit" class="checkout-button">Buy Item</button>
        </form>
    </div>
</body>
</html>
<?php } ?>
