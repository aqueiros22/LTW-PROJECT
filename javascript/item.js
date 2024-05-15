$(document).ready(function(){
    // Delegação de evento para adicionar ao carrinho
    $(document).on('click', '.add-to-cart', function(){
        var itemID = $(this).data('item-id');
        var button = $(this); // Armazena uma referência ao botão clicado

        $.ajax({
            url: '../actions/action_addtocart.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                console.log('Add to cart response:', response); // Log
                if(response.status === 'success') {
                    // Atualiza o botão para "Remover do carrinho"
                    button.removeClass('add-to-cart').addClass('remove-from-cart').text('Remove from cart');
                } else {
                    // Exibe uma mensagem de erro
                    alert('Failed to add item to cart: ' + response.message);
                }
            },
            error: function(xhr, status, error){
                console.error('Error adding item to cart:', error);
            }
        });
    });

    // Delegação de evento para remover do carrinho
    $(document).on('click', '.remove-from-cart', function(){
        var itemID = $(this).data('item-id');
        var button = $(this); // Armazena uma referência ao botão clicado

        $.ajax({
            url: '../actions/action_addtocart.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                console.log('Remove from cart response:', response); // Log
                if(response.status === 'success') {
                    // Atualiza o botão para "Adicionar ao carrinho"
                    button.removeClass('remove-from-cart').addClass('add-to-cart').text('Add to cart');
                } else {
                    // Exibe uma mensagem de erro
                    alert('Failed to remove item from cart: ' + response.message);
                }
            },
            error: function(xhr, status, error){
                console.error('Error removing item from cart:', error);
            }
        });
    });
});



$(document).ready(function(){
    $(document).on('click', '.add-to-wishlist', function(){
        var itemID = $(this).data('item-id');
        var button = $(this); // Armazena uma referência ao botão clicado

        $.ajax({
            url: '../actions/action_addtowishlist.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                if(response.status === 'success') {
                    console.log('Add to wishlist response:', response); // Log
                    button.removeClass('add-to-wishlist').addClass('remove-from-wishlist').text('Remove from wishlist');
                } else {
                    alert('Failed to add item to wishlist: ' + response.message);
                }
            },
            error: function(xhr, status, error){
                console.error('Error adding item to wishlist:', error);
            }
        });
    });

    $(document).on('click', '.remove-from-wishlist', function(){
        var itemID = $(this).data('item-id');
        var button = $(this); // Armazena uma referência ao botão clicado

        $.ajax({
            url: '../actions/action_addtowishlist.php',
            method: 'POST',
            data: { itemID: itemID },
            dataType: 'json',
            success: function(response){
                if(response.status === 'success') {
                    console.log('Remove from wishlist response:', response); // Log
                    button.removeClass('remove-from-wishlist').addClass('add-to-wishlist').text('Add to wishlist');
                } else {
                    alert('Failed to remove item from wishlist: ' + response.message);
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
                console.log('Send inquiry response:', response); // Log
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