<?php declare(strict_types = 1); ?>

<?php 
function drawfilter(PDO $db){ 
    $categories = get_all_Categories($db);
    $conditions = get_all_Conditions($db);
    $sizes = get_all_Sizes($db);
?>
  <form id="filter-form" class="filter-form" method="POST">
      <div class="filter-group">
        <label for="category">Category:</label>
        <select name="category" id="category">
            <option value="">Category</option>
            <?php foreach($categories as $category): ?>
                <option value="<?= $category['_CategoryName'] ?>"><?= $category['_CategoryName'] ?></option>
            <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label for="condition">Condition:</label>
        <select name="condition" id="condition">
            <option value="">Condition</option>
            <?php foreach($conditions as $condition): ?>
                <option value="<?= $condition['_ConditionName'] ?>"><?= $condition['_ConditionName'] ?></option>
            <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label for="size">Size:</label>
        <select name="size" id="size">
            <option value="">Size</option>
            <?php foreach($sizes as $size): ?>
                <option value="<?= $size['_SizeName'] ?>"><?= $size['_SizeName'] ?></option>
            <?php endforeach; ?>
        </select>
      </div>
        <div class="filter-group">
        <label for="category">Price:</label>
        <select name="price" id="price">
            <option value="-1">Price</option>
            <option value="0-19.99">0-19.99</option>
            <option value="20-39.99">20-39.99</option>
            <option value="40-59.99">40-59.99</option>
            <option value="60-79.99">60-79.99</option>
            <option value="80-1000000000000000000">80+</option>
        </select>
        </div>
        <button type="submit" class="filter-button">Filter</button>
    </form>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
$(document).ready(function(){
    $('#filter-form').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            url: '../actions/action_filter.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response){
                // Remove the old items
                $('#items').empty();

                // Add the new filtered items
                $('#items').html(response);
            }
        });
    });
});
</script>
<?php } ?>

<?php function drawItems(array $items) { ?>
  <section id="items">
  <link rel="stylesheet" href="/css/style.css">
    <?php foreach($items as $item) { 
        if ($item['seller'] == $_SESSION['_Username']) continue; // Adicione esta linha
    ?> 
      <article>
        <a href="../pages/item.php?id=<?=$item['id']?>">
            <img src="<?=$item['image']?>"><br>
            <strong>  <?=$item['brand']?><?=$item['']?> </strong>
        </a>
      </article>
    <?php } ?>
  </section>
<?php } ?>

<?php
function drawItem(array $item) {
    require_once('../database/connection.db.php');
    require_once('../database/items.class.php');
    require_once('../database/shoppingcart.class.php');
    require_once('../database/wishlist.class.php');
    $dbh = getDatabaseConnection();
    $cartID = $_SESSION['_Username'];
    $itemInCart = verify_if_item_exists_in_cart($dbh, $cartID, $item['id']);
    $itemInWishlist = verify_if_item_exists_in_wishlist($dbh, $cartID, $item['id']);
?>
<section id="item">
<link rel="stylesheet" href="../css/style.css">
    <article>
    <img src="<?=$item['image']?>">
    <p><strong>Seller:</strong> <?=$item['seller'] ?> </p>
    <p><strong>Category:</strong> <?=$item['category']?></p>
    <p><strong>Brand:</strong> <?=$item['brand']?></p>
    <p><strong>Model:</strong> <?=$item['model']?></p>
    <p><strong>Size:</strong> <?=$item['size']?></p>
    <p><strong>Condition:</strong> <?=$item['condition']?></p>
    <p><strong>Price:</strong> <?=$item['price']?></p>
    <p><strong>Quantity:</strong> <?=$item['quantity']?></p>
    <p><strong>Description:</strong> <?=$item['description']?></p>
    <?php if(isset($_SESSION['_Username'])): ?>
        <div class="button-container">
            <?php if($itemInCart): ?>
                <button class="remove-from-cart" data-item-id="<?=$item['id']?>">Remove from cart</button>
            <?php else: ?>
                <button class="add-to-cart" data-item-id="<?=$item['id']?>">Add to cart</button>
            <?php endif; ?>
            <?php if($itemInWishlist): ?>
                <button class="remove-from-wishlist" data-item-id="<?=$item['id']?>">Remove from wishlist</button>
            <?php else: ?>
                <button class="add-to-wishlist" data-item-id="<?=$item['id']?>">Add to wishlist</button>
            <?php endif; ?>
        </div>
    <form class="add-inquiry" method="POST">
        <input type="hidden" name="sellerID" value="<?=$item['sellerid']?>"> 
        <input type="hidden" name="itemID" value="<?=$item['id']?>">
        <input type="hidden" name="buyerID" value="<?=$_SESSION['_Username']?>">
        <textarea class="messageBox" name="message" placeholder="Any question?" required></textarea>
    <button type="submit">Send seller a message</button>
</form>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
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

</script>

        <?php endif; ?>
        </article>
    </section>
    
<?php } ?>

<?php
function drawItemWithoutButtons(array $item) {
?>
<section id="item">
<link rel="stylesheet" href="../css/style.css">
    <article>
    <img src="<?=$item['image']?>">
    <p><strong>Seller:</strong> <?=$item['seller'] ?> </p>
    <p><strong>Category:</strong> <?=$item['category']?></p>
    <p><strong>Brand:</strong> <?=$item['brand']?></p>
    <p><strong>Model:</strong> <?=$item['model']?></p>
    <p><strong>Size:</strong> <?=$item['size']?></p>
    <p><strong>Condition:</strong> <?=$item['condition']?></p>
    <p><strong>Price:</strong> <?=$item['price']?></p>
    <p><strong>Quantity:</strong> <?=$item['quantity']?></p>
    <p><strong>Description:</strong> <?=$item['description']?></p>
    <p><strong>Log in to get acess to add the item to cart and wishlist</strong></p>
    </article>
</section>
<?php
}
?>
