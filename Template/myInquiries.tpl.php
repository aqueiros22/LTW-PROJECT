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
                </form>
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

    // Atualize as consultas a cada 5 segundos
    setInterval(updateInquiries, 5000);

    document.getElementById('inquiries-form').addEventListener('submit', function(event) {
        event.preventDefault();

        var request = new XMLHttpRequest();
        request.open('POST', '../actions/action_respond_inquiries.php', true);
        request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        request.onload = function() {
            if (request.status >= 200 && request.status < 400) {
                var response = JSON.parse(request.responseText);
                if (response.status === 'success') {
                    updateInquiries(); // Atualize as consultas depois de enviar uma resposta
                } else {
                    console.error(response.message);
                }
            } else {
                console.error('Server responded with an error.');
            }
        };

        var data = {
            inquiryID: document.querySelector('input[name="inquiryID"]').value,
            response: document.querySelector('textarea[name="response"]').value,
            respond: true
        };

        request.send(encodeForAjax(data));
    });

    function encodeForAjax(data) {
        return Object.keys(data).map(function(key) {
            return encodeURIComponent(key) + '=' + encodeURIComponent(data[key]);
        }).join('&');
    }
});
</script>
    </div>
</body>
</html>
<?php } ?>
