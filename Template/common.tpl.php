
<?php function drawHeader() {     ?>
<!DOCTYPE html>
<html lang="en-US">
  <head>
  <link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
    <title>Hyper Style</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../css/style.css">
  </head>
  <body>

    <header>
        <a href="../index.php">
        <img id="logo" src="/images/logo.png">
        </a>
        <p id ="lemma">Your style is in our products</p>
        
        <button onclick="RedirectToLogin()">Login</button>
        <script>
          function RedirectToLogin(){
            window.location.href = "../pages/login.php";
          }
        </script>
      </form>
    </header>  
<?php } ?>

<?php function drawHeaderForLogin() {     ?>
  <!DOCTYPE html>
<html lang="en-US">
  <head>
  <link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
    <title>Hyper Style</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../css/style.css">
  </head>
  <body>

    <header>
        <a href="../index.php">
        <img id="logo" src="/images/logo.png">
        </a>
        
        <p id ="lemma">Your style is in our products</p>

        <button onclick="RedirectToLogin()">Register</button>
        <script>
          function RedirectToLogin(){
            window.location.href = "../pages/register.php";
          }
        </script>
      
      </form>
    </header>  
<?php } ?>


<?php function drawLoginForm() { ?>
  <section id="login">
    <h1>Login</h1>
    <form action="../actions/action_login.php" method="POST">
      <input type="text" name="_Username" placeholder="Username" required>
      <input type="password" name="_PasswordHash" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </section>
<?php } ?>


<?php function drawRegisterForm() { ?>
  <section id="register">
    <h1>Register</h1>
    <form action="../actions/action_register.php" method="POST">
      <input type="text" name="_Username" placeholder="Username" required>
      <input type="email" name="_Email" placeholder="Email" required>
      <input type="text" name="_Fullname" placeholder="Full Name" required>
      <input type="password" name="_PasswordHash" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
  </section>
<?php } ?>


<?php function drawHeaderwithoutLogin() { ?>
  <!DOCTYPE html>
<html lang="en-US">
  <head>
  <link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
    <title>Hyper Style</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="/css/style.css">
  </head>
  <body>

    <header>
        <a href="../index.php">
        <img id="logo" src="/images/logo.png">
        </a>
        <p id ="lemma">Your style is in our products</p>
        <button type="submit" oneclick="RedirectToCart()">Shopping cart</button>
        <script>
          function RedirectToCart(){
            window.location.href = "../pages/cart.php";
          }
        </script>
<button type="submit" onclick="RedirectToLogin()">Logout</button>
        <script>
          function RedirectToLogin(){
            window.location.href = "../actions/action_logout.php";
          }
        </script>
        <button type="submit" onclick="RedirectToAddItem()">Add Item</button>
        <script>
          function RedirectToAddItem(){
            window.location.href = "../pages/add_item.php";
          }
        </script>
</form>
    </header>  
<?php } ?>



<?php function drawFooter() { ?>
  <footer>
    <p>&copy; Hyper Style 2020</p>
  </footer>
  </body>
</html>
<?php } ?>

