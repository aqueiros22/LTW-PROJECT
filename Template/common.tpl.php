<?php 
  declare(strict_types = 1); 

  require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawHeader(Session $session) {
     ?>
     <!DOCTYPE html>
     <html lang="en">
       <head>
         <title>Hyper Style</title>
         <meta charset="utf-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <link rel="stylesheet" href="../css/style.css"> //fazer o style.css
         <script src="../javascript/script.js" defer></script> 
       </head>
       <body>

         <header>
           <h1><a href="/">Hyper Style</a></h1>
           <?php 
            if(!session->isLoggedIn()) {
              drawLoginForm($session);}
           ?>
         </header>
        <main>
            <div class="grid-container">
                <?php
                    $query = $db->query("SELECT * FROM Items");
                    $items = $query->fetchAll(PDO::FETCH_ASSOC);
                    include 'item.tpl.php';
                    foreach ($items as $item) {
                          echo drawItem($item);
                   } 
                   ?>
            </div>
        </main>       
     <?php } ?>
     
          
     <?php function drawLoginForm() { ?>
       <form action="../actions/action_login.php" method="post" class="login">
         <input type="_Email" name="email" placeholder="email">
         <input type="_PasswordHash" name="password" placeholder="password">
         <a href="../pages/register.php">Register</a>
         <button type="submit">Login</button>
       </form>
     <?php } ?>
     