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
    <div class="container">
        <h2>Messages from Buyer</h2>
        <table class="inquiries-table">
            <tr>
                <th class="header">Inquiry ID</th>
                <th class="header">My Username</th>
                <th class="header">Buyer Username</th>
                <th class="header">My Item Brand</th>
                <th class="header">Buyer Message</th>
                <th class="header">My response</th>
                <th class="header">Inquiry Date</th>
            </tr>
            <?php foreach ($inquiries as $inquiry) { ?>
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
        <form action="../actions/action_respond_inquiries.php" method="POST" class="inquiries-form">
            <input type="number" name="inquiryID" class="inquiries-input" placeholder="Inquiry ID" required>
            <textarea id="messageBox-response" name="response" class="inquiries-textarea" placeholder="Write your response here" required></textarea>
            <button type="submit" name="respond" class="inquiries-button">Respond to Inquiry</button> 
            <button type="submit" name="delete" class="inquiries-button-deleted">Delete Inquiry</button>
        </form>

    </div>
</body>
</html>
<?php } ?>


<?php function drawRespondedInquiries($inquiries) { ?>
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
            <?php foreach ($inquiries as $inquiry) { ?>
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
