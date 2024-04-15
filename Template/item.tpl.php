<?php declare(strict_types = 1); ?>

<?php function drawItems(array $items) { ?>
  <h2>Items</h2>
  <section id="items">
  <link rel="stylesheet" href="/css/style.css">

    <?php foreach($items as $item) { ?> 
      <article>
        <img src="https://picsum.photos/200?<?=$item['id']?>">
        <a href="item.php?id=<?=$item['id']?>"><?=$item['brand']?><?=$item['model']?></a>
      </article>
    <?php } ?>
  </section>
<?php } ?>

<?php function drawItem(string $id, array $items) { ?>
    <h2><?=$id?></h2>
    <section id="item">
    <link rel="stylesheet" href="/css/style.css">
        <?php foreach ($items as $item) { ?>
            <article>
            <img src="https://picsum.photos/200?<?=$item['id']?>">
                <a href="item.php?id=<?=$item['id']?>"><?=$item['description']?></a>
                </article>
        <?php } ?>
    </section>
<?php } ?>