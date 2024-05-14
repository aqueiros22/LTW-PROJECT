<?php function drawbutton() { ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>

<form id="inquiries-form" class="inquiries-form">
    <input type="number" name="inquiryID" class="inquiries-input" placeholder="Inquiry ID" required>
    <textarea id="messageBox-response" name="response" class="inquiries-textarea" placeholder="Write your response here" required></textarea>
    <button type="submit" name="respond" class="inquiries-button">Respond to Inquiry</button> 
</form>

    <script>
    function updateMessages(){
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

document.getElementById('inquiries-form').addEventListener('submit', function(event) {
    event.preventDefault();

    var request = new XMLHttpRequest();
    request.open('POST', '../actions/action_respond_inquiries.php', true);
    request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    request.onload = function() {
    if (request.status >= 200 && request.status < 400) {
        // Verifique se a resposta não está vazia e é um JSON válido
        if (request.responseText !== null && request.responseText !== '') {
            try {
                var response = JSON.parse(request.responseText);
                if (response.status === 'success') {
                    alert(response.message);
                } else {
                    console.error(response.message);
                }
                updateMessages(); // Atualiza as mensagens após o envio bem-sucedido
            } catch (e) {
                console.error('Error parsing JSON: ', e);
            }
        } else {
            console.error('Empty response from server.');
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

    </script>

<?php } ?>