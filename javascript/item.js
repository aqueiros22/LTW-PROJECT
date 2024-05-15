$(document).ready(function(){
    $('.add-to-cart').on('click', function(){
        var itemID = $(this).data('item-id');
        console.log('Adding item to cart:', itemID); // Log

        $.ajax({
            url: '../actions/action_addtocart.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                console.log('Add to cart response:', response); // Log
                if(response.status === 'success') {
                    location.reload();
                } else {
                    var errorModal = document.createElement('div');
                                errorModal.id = 'errorModal';
                                errorModal.style.display = 'block';
                                errorModal.style.position = 'fixed';
                                errorModal.style.zIndex = '1';
                                errorModal.style.left = '0';
                                errorModal.style.top = '0';
                                errorModal.style.width = '100%';
                                errorModal.style.height = '100%';
                                errorModal.style.overflow = 'auto';
                                errorModal.style.backgroundColor = 'rgba(0,0,0,0.4)';
                                errorModal.innerHTML = `
                                    <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <p style="font-family: 'Bungee Spice', cursive;">Failed to add the item to cart: ${response.message}</p>
                                        <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').remove()">OK</button>
                                    </div>
                                `;
                                document.body.appendChild(errorModal);
                }
            },
            error: function(xhr, status, error){
                console.error('Error adding item to cart:', error);
            }
        });
    });

    $('.remove-from-cart').on('click', function(){
        var itemID = $(this).data('item-id');
        console.log('Removing item from cart:', itemID); // Log

        $.ajax({
            url: '../actions/action_addtocart.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                console.log('Remove from cart response:', response); // Log
                if(response.status === 'success') {
                    location.reload(); // Reload the page to update the button
                } else {
                    var errorModal = document.createElement('div');
                                errorModal.id = 'errorModal';
                                errorModal.style.display = 'block';
                                errorModal.style.position = 'fixed';
                                errorModal.style.zIndex = '1';
                                errorModal.style.left = '0';
                                errorModal.style.top = '0';
                                errorModal.style.width = '100%';
                                errorModal.style.height = '100%';
                                errorModal.style.overflow = 'auto';
                                errorModal.style.backgroundColor = 'rgba(0,0,0,0.4)';
                                errorModal.innerHTML = `
                                    <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <p style="font-family: 'Bungee Spice', cursive;">Failed to remove item from cart: ${response.message}</p>
                                        <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').remove()">OK</button>
                                    </div>
                                `;
                                document.body.appendChild(errorModal);
                }
            },
            error: function(xhr, status, error){
                console.error('Error removing item from cart:', error);
            }
        });
    });
});



$(document).ready(function(){
    $('.add-to-wishlist').on('click', function(){
        var itemID = $(this).data('item-id');
        console.log('Adding item to wishlist:', itemID); // Log

        $.ajax({
            url: '../actions/action_addtowishlist.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                console.log('Add to wishlist response:', response); // Log
                if(response.status === 'success') {
                    location.reload();
                } else {
                    var errorModal = document.createElement('div');
                                errorModal.id = 'errorModal';
                                errorModal.style.display = 'block';
                                errorModal.style.position = 'fixed';
                                errorModal.style.zIndex = '1';
                                errorModal.style.left = '0';
                                errorModal.style.top = '0';
                                errorModal.style.width = '100%';
                                errorModal.style.height = '100%';
                                errorModal.style.overflow = 'auto';
                                errorModal.style.backgroundColor = 'rgba(0,0,0,0.4)';
                                errorModal.innerHTML = `
                                    <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <p style="font-family: 'Bungee Spice', cursive;">Failed to add item to wishlist: ${response.message}</p>
                                        <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').remove()">OK</button>
                                    </div>
                                `;
                                document.body.appendChild(errorModal);
                }
            },
            error: function(xhr, status, error){
                console.error('Error adding item to wishlist:', error);
            }
        });
    });

    $('.remove-from-wishlist').on('click', function(){
        var itemID = $(this).data('item-id');
        console.log('Removing item from wishlist:', itemID);

        $.ajax({
            url: '../actions/action_addtowishlist.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                console.log('Remove from wishlist response:', response);
                if(response.status === 'success') {
                    location.reload();
                } else {
                    var errorModal = document.createElement('div');
                                errorModal.id = 'errorModal';
                                errorModal.style.display = 'block';
                                errorModal.style.position = 'fixed';
                                errorModal.style.zIndex = '1';
                                errorModal.style.left = '0';
                                errorModal.style.top = '0';
                                errorModal.style.width = '100%';
                                errorModal.style.height = '100%';
                                errorModal.style.overflow = 'auto';
                                errorModal.style.backgroundColor = 'rgba(0,0,0,0.4)';
                                errorModal.innerHTML = `
                                    <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <p style="font-family: 'Bungee Spice', cursive;">Failed to remove item from wishlist: ${response.message}</p>
                                        <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').remove()">OK</button>
                                    </div>
                                `;
                                document.body.appendChild(errorModal);
                }
            },
            error: function(xhr, status, error){
                console.error('Error removing item from wishlist:', error);
            }
        });
    });
});
$(document).ready(function(){
    $('.add-inquiry').on('submit', function(e){
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: '../actions/action_inquiries.php',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response){
                if(response.status === 'success') {
                    $('.messageBox').val('');
                } else {
                    alert('Failed to send message: ' + response.message);
                }
            },
            error: function(xhr, status, error){
                console.error('Error sending message:', error);
            }
        });
    });
});