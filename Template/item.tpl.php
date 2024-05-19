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
    <script src="../javascript/filter.js"></script>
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
            <strong>  <?=$item['model']?><?=$item['']?> </strong>
            <div class="item">
            <p>Seller: <strong><?=$item['seller']?></strong></p>
            <p>Size: <strong><?=$item['size']?></strong></p>
            <p>Price: <strong><?=$item['price']?>€</strong></p>
            </div>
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
    require_once('../database/users.class.php');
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
                <?php if($_SESSION['_Username'] != get_userid($dbh, $item['seller'])): ?>
                <button class="propose-trade" onclick="window.location.href='trade-item.php?item_id=<?=$item['id']?>'">Propose trade</button>
                <?php else: ?>
                    <button class="propose-trade" onclick="document.getElementById('tradeErrorModal').style.display='block'">Propose trade</button>
                <?php endif; ?>
            </div>
            <div id="tradeErrorModal" style="display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgb(0,0,0); background-color: rgba(0,0,0,0.4);">
            <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <p style="font-family: 'Bungee Spice', cursive;">You cannot propose a trade for your own item.</p>
                <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-top: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('tradeErrorModal').style.display='none'">OK</button>
            </div>
        </div>
        <div id="errorModal" style="display: none; position: fixed; z-index: 1; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgb(0,0,0); background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fefefe; margin: auto; position: absolute; top: 0; left: 0; bottom: 0; right: 0; width: fit-content; height: fit-content; padding: 20px; border: 1px solid #888; display: flex; flex-direction: column; align-items: center; justify-content: center;">
        <p id="errorMessage" style="font-family: 'Bungee Spice', cursive;"></p>
        <button style="background-color: #333; color: #fff; border: none; padding: 10px 20px; margin-top: 10px; cursor: pointer; transition: background-color 0.3s ease; height: 45px; width: 120px;" onclick="document.getElementById('errorModal').style.display='none'">OK</button>
        </div>
        </div>
            
    <form class="add-inquiry" method="POST">
        <input type="hidden" name="sellerID" value="<?=$item['sellerid']?>"> 
        <input type="hidden" name="itemID" value="<?=$item['id']?>">
        <input type="hidden" name="buyerID" value="<?=$_SESSION['_Username']?>">
        <textarea class="messageBox" name="message" placeholder="Any question?" required></textarea>
    <button type="submit">Send seller a message</button>
</form>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="../javascript/item.js"></script>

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
<?php
function drawTradeForm(PDO $db, array $item, int $userId) {
    $userItems = getMyItems($db, $userId);
    if (empty($userItems)) {
        echo '<div id="no-items-message">You have no items to trade</div>';
        return;
    }
    ?>
    <form id="trade-proposal-form" method="post" action="../actions/action_trade.php">
        <input type="hidden" name="requested_item_id" value="<?=$item['id']?>">
        <input type="hidden" name="seller_id" value="<?=$item['seller']?>">
        <label for="address">Address to send the item:</label>
        <input type="text" id="address" name="address">
        <label for="offered_item_id">Select an item to offer:</label>
        <select id="offered_item_id" name="offered_item_id">
            <option value="">Select your item</option>
            <?php foreach ($userItems as $userItem): ?>
                <option value="<?=$userItem['id']?>"><?=$userItem['brand']?> <?=$userItem['model']?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Submit Proposal">
    </form>
    <?php
}
?>
<?php
function drawTradeResponseForm(PDO $db, int $userId, array $trade) {
    ?>
    <form id="trade-response-form" method="post" action="../actions/action_trade_response.php">
        <label for="trade_id">Trade ID:</label>
        <input type="number" id="trade_id" name="trade_id" value="<?=$trade['id']?>">
        <label for="response_message">Your response:</label>
        <select id="response_message" name="response_message">
        <option value="reject">Reject</option>
        <option value="accept">Accept</option>
        </select>
        <label for="address">Address to send the item:</label>
        <input type="text" id="address" name="address">
        <input type="submit" value="Submit Response">
    </form>
    <?php
}
?>
