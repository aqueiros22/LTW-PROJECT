<!DOCTYPE html>
<html lang="en-US">
  <head>
    <link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
    <title>Music Shop</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="/css/style.css"> 
  </head>
  <body>
    <header>
      <img id="logo" src="/images/logo.png">
      <p id ="lemma">Your style is in our products</p>
    </header>

    <main>
    <?php
    $id = $_GET['id'];
    $imagePath = "images/item" . $id . ".png";
    ?>
  
    <img src="<?php echo $imagePath; ?>" alt="Item">
    </main>

    <footer>
      LTW Music Example &copy; 2022
    </footer>
  </body>
</html>