<?php function drawItemsinCart(array $items) { ?>
  <h2>Shopping Cart</h2>
  <section id="items">
  <link rel="stylesheet" href="/css/style.css">
    
    <?php foreach($items as $item) { ?> 
      <article>
        <img src="https://picsum.photos/200?<?=$item['id']?>">
        <a href="../pages/item_in_cart.php?id=<?=$item['id']?>"><?=$item['brand']?><?=$item['']?></a>
      </article>
    <?php } ?>
  </section>
<?php } ?>


<?php 
function drawIteminCart(array $item) { ?>
    <h2>Shopping Cart</h2>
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
        <form action="../actions/action_removefromcart.php" method="POST">
            <input type="hidden" name="itemID" value=<?=$item['id']?>> 
            <button type="submit">Remove from cart</button>
        </article>
    </section>
<?php } ?>
