<?php function drawSoldItems($Items) { ?>
  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Inquiries</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
  <h2>My Sold Items</h2>
  <table class="inquiries-table">
    <tr>
      <th class="header">Transaction ID</th>
      <th class="header">Shipping Address</th>
      <th class="header">Shipping Date</th>
      <th class="header">Item ID</th>
      <th class="header">Seller ID</th>
      <th class="header">Category</th>
      <th class="header">Brand</th>
      <th class="header">Model</th>
      <th class="header">Size</th>
      <th class="header">Condition</th>
      <th class="header">Price</th>
      <th class="header">Buyer Username</th>
      <th class="header">Seller Username</th>
    </tr>
    <?php foreach ($Items as $Item) { ?>
      <tr>
        <td><?php echo $Item['TransactionID']; ?></td>
        <td><?php echo $Item['ShippingAddress']; ?></td>
        <td><?php echo $Item['ShippingDate']; ?></td>
        <td><?php echo $Item['ItemID']; ?></td>
        <td><?php echo $Item['SellerID']; ?></td>
        <td><?php echo $Item['Category']; ?></td>
        <td><?php echo $Item['Brand']; ?></td>
        <td><?php echo $Item['Model']; ?></td>
        <td><?php echo $Item['Size']; ?></td>
        <td><?php echo $Item['Condition']; ?></td>
        <td><?php echo $Item['Price']; ?></td>
        <td><?php echo $Item['BuyerUsername']; ?></td>
        <td><?php echo $Item['SellerUsername']; ?></td>
      </tr>
    <?php } ?>
  </table>
<?php } ?>
    </div>
</body>
</html>
