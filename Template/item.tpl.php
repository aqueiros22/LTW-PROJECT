<?php declare(strict_types = 1); ?>

<?php function drawfilter(){ ?>
    <form action="../actions/action_filter.php" method="POST" class="filter-form">
      <div class="filter-group">
        <label for="category">Category:</label>
        <select name="category" id="category">
                    <option value="">Category</option>
                    <option value="Men's Clothing">Men's Clothing</option>
                    <option value="Women's Clothing"> Women's Clothing</option>
                    <option value="Kid's Clothing">Kid's Clothing</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Shoes">Shoes</option>
                    <option value="Sportswear">Sportswear</option>
                    <option value="Summer Wear">Summer Wear</option>
                    <option value="Winter Wear">Winter Wear</option>
                    <option value="Formal Wear">Formal Wear</option>
                    <option value="Casual Wear">Casual Wear</option>
        </select>
        </div>
        <div class="filter-group">
        <label for="category">Condition:</label>
        <select name="condition" id="condition">
                <option value="">Condition</option>
                <option value="New">New</option>
                <option value="Used">Used</option>
                <option value="Like New">Like New</option>
                <option value="Pre-owned">Pre-owned</option>
                <option value="Vintage">Vintage</option>
                <option value="Second-hand">Second-hand</option>
                <option value="Excellent condition">Excellent condition</option>
                <option value="Good condition">Good condition</option>
                <option value="Fair condition">Fair condition</option>
                <option value="Poor condition">Poor condition</option>
        </select>
        </div>
        <div class="filter-group">
        <label for="category">Price:</label>
        <select name="price" id="price">
            <option value="-1">Price</option>
            <option value="0-20">0-20</option>
            <option value="20-40">20-40</option>
            <option value="40-80">40-80</option>
            <option value="+80">+80</option>
        </select>
        </div>
        <button type="submit" class="filter-button">Filter</button>
    </form>
<?php } ?>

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

