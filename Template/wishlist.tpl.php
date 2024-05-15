<?php function drawItemsinWishlist(array $items) { ?>
  <style>
h2 {font-family: 'Bungee Spice', cursive;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
  <h2>Wishlist</h2>
  <section id="items">
  <link rel="stylesheet" href="/css/style.css">
    
    <?php foreach($items as $item) { ?> 
      <article>
      <a href="../pages/item_in_wishlist.php?id=<?=$item['id']?>">
        <img src="<?=$item['image']?>">
        <?=$item['brand']?><?=$item['']?>
      </a>
      </article>
    <?php } ?>
  </section>
<?php } ?>


<?php
function drawIteminWishlist(array $item) {
  require_once('../database/connection.db.php');
  require_once('../database/items.class.php');
  require_once('../database/shoppingcart.class.php');
  require_once('../database/wishlist.class.php');
  $dbh = getDatabaseConnection();
  $cartID = $_SESSION['_Username'];
  $itemInCart = verify_if_item_exists_in_cart($dbh, $cartID, $item['id']);
  $itemInWishlist = verify_if_item_exists_in_wishlist($dbh, $cartID, $item['id']); ?>
  <style>
h2 {font-family: 'Bungee Spice', cursive;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
  <h2>Wishlist</h2>
  <section id="item">
    <link rel="stylesheet" href="../css/style.css">
        <article>
        <img src="<?=$item['image']?>">
        <p><strong>Category:</strong> <?=$item['category']?></p>
        <p><strong>Brand:</strong> <?=$item['brand']?></p>
        <p><strong>Model:</strong> <?=$item['model']?></p>
        <p><strong>Size:</strong> <?=$item['size']?></p>
        <p><strong>Condition:</strong> <?=$item['condition']?></p>
        <p><strong>Price:</strong> <?=$item['price']?></p>
        <p><strong>Quantity:</strong> <?=$item['quantity']?></p>
        <p><strong>Description:</strong> <?=$item['description']?></p>
        <div class= "button-2">
        <?php if($itemInCart): ?>
                    <button class="remove-from-cart" data-item-id="<?=$item['id']?>">Remove from cart</button>
                <?php else: ?>
                    <button class="add-to-cart" data-item-id="<?=$item['id']?>">Add to cart</button>
                <?php endif; ?>          <form action="../actions/action_removefromwishlist.php" method="POST">
              <input type="hidden" name="itemID" value=<?=$item['id']?>> 
              <button class="item-button" type="submit">Remove from wishlist</button>
          </form>
          <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="../javascript/item.js"></script>
        </div>
        </article>
    </section>
<?php } ?>