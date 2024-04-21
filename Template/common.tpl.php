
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
        <img id="logo" src="/images/logo.png">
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


<?php function drawLoginForm() { ?>
  <section id="login">
    <h1>Login</h1>
    <form action="../actions/action_login.php" method="POST">
      <input type="text" name="_Username" placeholder="Username" required>
      <input type="password" name="_PasswordHash" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <a> Don't have an account? <a href="../pages/register.php">Register</a> </a>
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
    <p> Already have an account? <a href="../pages/login.php">Login</a> </p>
    <p> Change your mind? <a href="../index.php">Home page </a> </p>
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
        <img id="logo" src="/images/logo.png">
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

