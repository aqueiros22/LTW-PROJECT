<?php function drawSoldItems($Items) { ?>
  <h1>My Sold Items</h1>
  <table>
    <tr>
      <th>Transaction ID</th>
      <th>Shipping Address</th>
      <th>Shipping Date</th>
      <th>Item ID</th>
      <th>Seller ID</th>
      <th>Category</th>
      <th>Brand</th>
      <th>Model</th>
      <th>Size</th>
      <th>Condition</th>
      <th>Price</th>
      <th>Buyer Username</th>
      <th>Seller Username</th>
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
