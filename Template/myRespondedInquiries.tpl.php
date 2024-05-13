
<?php function drawRespondedInquiries($responded_inquiries) { ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responded messages</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h2>Resposes from Seller</h2>
        <table class="inquiries-table">
            <tr>
                <th class="header">Inquiry ID</th>
                <th class="header">Seller username</th>
                <th class="header">My Username</th>
                <th class="header">Item Brand</th>
                <th class="header">My message</th>
                <th class="header">Response</th>
                <th class="header">Inquiry Date</th>
            </tr>
            <?php foreach ($responded_inquiries as $inquiry) { ?>
            <tr>
                <td><?php echo $inquiry['_InquiryID']; ?></td>
                <td><?php echo $inquiry['_SellerUsername']; ?></td>
                <td><?php echo $inquiry['_BuyerUsername']; ?></td>
                <td><?php echo $inquiry['_ItemBrand']; ?></td>
                <td><?php echo $inquiry['_MessageBuyer']; ?></td>
                <td><?php echo $inquiry['_MessageSeller']; ?></td>
                <td><?php echo $inquiry['_InquiryDate']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
<?php } ?>


