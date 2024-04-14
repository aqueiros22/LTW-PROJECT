<?php 
function drawItem($item) { ?>
    <form class="item-form">
        <img class="item-image" src="../images/<?=$item['_ImageURL']?>" alt="<?=$item['_Description']?>">
        <div class="item-details">
            <h2 class="item-description"><?=$item['_Description']?></h2>
            <p class="item-size"><?=$item['_Size']?></p>
            <p class="item-price"><?=$item['_Price']?>€</p>
        </div>
        <div class="item-buttons">
            <button type="submit" class="message-seller-button">Message to Seller</button>
            <button type="submit" class="add-to-cart-button">Add to cart</button>
        </div>
    </form>
<?php } ?>