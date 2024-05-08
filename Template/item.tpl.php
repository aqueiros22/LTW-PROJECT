<?php declare(strict_types = 1); ?>



<?php function drawItems(array $items) { ?>
  <h2>Items</h2>
  <section id="items">
  <link rel="stylesheet" href="/css/style.css">

    <?php foreach($items as $item) { ?> 
      <article>
        <img src="https://picsum.photos/200?<?=$item['id']?>">
        <a href="../pages/item.php?id=<?=$item['id']?>"><?=$item['brand']?><?=$item['']?></a>
      </article>
    <?php } ?>
  </section>
<?php } ?>

<?php 
function drawItem(array $item) { ?>
    
    <section id="item">
    <link rel="stylesheet" href="../css/style.css">
        <article>
        <img src="https://picsum.photos/200?<?=$item['id']?>">
        <p><strong>Category:</strong> <?=$item['category']?></p>
        <p><strong>Brand:</strong> <?=$item['brand']?></p>
        <p><strong>Model:</strong> <?=$item['model']?></p>
        <p><strong>Size:</strong> <?=$item['size']?></p>
        <p><strong>Condition:</strong> <?=$item['condition']?></p>
        <p><strong>Price:</strong> <?=$item['price']?></p>
        <p><strong>Quantity:</strong> <?=$item['quantity']?></p>
        <p><strong>Description:</strong> <?=$item['description']?></p>
        <form action="../actions/action_addtocart.php" method="POST">
            <input type="hidden" name="itemID" value=<?=$item['id']?>> 
            <button type="submit">Add to cart</button>
        </form>
        <form action="../actions/action_addtowishlist.php" method="POST">
            <input type="hidden" name="itemID" value=<?=$item['id']?>> 
            <button type="submit">Add to wishlist</button>
        </form>
        <form action="../actions/action_inquiries.php" method="POST">
            <input type="hidden" name="sellerID" value=<?=$item['seller']?>> 
            <input type="hidden" name="itemID" value=<?=$item['id']?>>
            <input type="hidden" name="buyerID" value=<?=$_SESSION['_Username']?>>
            <textarea id="messageBox" name="message" placeholder="Any question?" required></textarea>
            <button type="submit">Send seller a message</button>
        </form>
        </article>
    </section>
<?php } ?>

