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
                
                <script>
$(document).ready(function() {
    function updateInquiries() {
        $.ajax({
            type: "GET",
            url: "../actions/get_updated_inquiries.php",
            dataType: "json",
            success: function(inquiries) {
                var html = '';
                for (var i = 0; i < inquiries.length; i++) {
                    var inquiry = inquiries[i];
                    html += '<tr>';
                    html += '<td>' + inquiry._InquiryID + '</td>';
                    html += '<td>' + inquiry._SellerUsername + '</td>';
                    html += '<td>' + inquiry._BuyerUsername + '</td>';
                    html += '<td>' + inquiry._ItemBrand + '</td>';
                    html += '<td>' + inquiry._MessageBuyer + '</td>';
                    html += '<td>' + inquiry._MessageSeller + '</td>';
                    html += '<td>' + inquiry._InquiryDate + '</td>';
                    html += '</tr>';
                }
                $('#inquiries-body').html(html);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    // Chame updateInquiries uma vez quando a página for carregada
    updateInquiries();

});
</script>
    </div>
</body>
</html>
<?php } ?>
