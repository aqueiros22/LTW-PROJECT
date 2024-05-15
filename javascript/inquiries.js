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

    updateInquiries();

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
                    updateInquiries();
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