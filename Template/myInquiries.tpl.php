<?php function drawMyInquiries($inquiries) { ?>
  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Inquiries</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div >
        <h2 >Inquiries</h2>
        <table >
            <tr>
                <th>Inquiry ID</th>
                <th>Seller ID</th>
                <th>Buyer ID</th>
                <th>Item ID</th>
                <th>Message</th>
                <th>Inquiry Date</th>
            </tr>
            <?php foreach ($inquiries as $inquiry) { ?>

            <tr>
                <td><?php echo $inquiry['_InquiryID']; ?></td>
                <td><?php echo $inquiry['_SellerID']; ?></td>
                <td><?php echo $inquiry['_BuyerID']; ?></td>
                <td><?php echo $inquiry['_ItemID']; ?></td>
                <td><?php echo $inquiry['_Message']; ?></td>
                <td><?php echo $inquiry['_InquiryDate']; ?></td>
            </tr>
            <?php } ?>

        </table> 
    </div>
</body>
</html>
<?php } ?>