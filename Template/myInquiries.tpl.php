<?php function drawMyInquiries() { ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Inquiries</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <div class="container">
    <style>
h2 {font-family: 'Bungee Spice', cursive;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
        <h2>Messages from Buyer</h2>
        <table class="inquiries-table1">
            <tr>
                <th class="header">Inquiry ID</th>
                <th class="header">My Username</th>
                <th class="header">Buyer Username</th>
                <th class="header">My Item Brand</th>
                <th class="header">Buyer Message</th>
                <th class="header">My response</th>
                <th class="header">Inquiry Date</th>
            </tr>
            </thead>
    <tbody id="inquiries-body">
        <!-- As consultas serão adicionadas aqui -->
    </tbody>
            </table>
            <form id="inquiries-form" class="inquiries-form">
    <input type="number" name="inquiryID" class="inquiries-input" placeholder="Inquiry ID" required>
    <textarea id="messageBox-response" name="response" class="inquiries-textarea" placeholder="Write your response here" required></textarea>
    <button type="submit" name="respond" class="inquiries-button">Respond to Inquiry</button> 
    <button type="submit" name="remove" class="inquiries-button">Remove Inquiry</button>
</form>
<script src="../javascript/inquiries.js"></script>

    </div>
</body>
</html>
<?php } ?>
