<?php function drawRespondedInquiries() { ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responded messages</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>Responses from Seller</h2>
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
            </thead>
    <tbody id="inquiries-body2">
    </tbody>
            </table>
            <script src="../javascript/respondinquiries.js"></script>
    </div>
</body>
</html>
<?php } ?>