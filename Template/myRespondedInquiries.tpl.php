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
        <!-- As consultas serão adicionadas aqui -->
    </tbody>
            </table>
            <script>
$(document).ready(function() {
    function updateInquiries() {
        $.ajax({
            type: "GET",
            url: "../actions/get_inquiries.php",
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
                $('#inquiries-body2').html(html);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    // Chame updateInquiries uma vez quando a página for carregada
    updateInquiries();

    // Atualize as consultas a cada 5 segundos
    setInterval(updateInquiries, 5000);
});
    </script>
    </div>
</body>
</html>
<?php } ?>