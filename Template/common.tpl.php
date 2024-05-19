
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
  <style>
h1 {font-family: 'Bungee Spice', cursive;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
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
  <style>
h1 {font-family: 'Bungee Spice', cursive;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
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

<?php function drawEditProfileForm(PDO $dbh, int $UserID) { 
    // Fetch user data
    $stmt = $dbh->prepare('SELECT _Email, _FullName , _Username FROM Users WHERE _UserID = ?');
    $stmt->execute([$UserID]);
    $user = $stmt->fetch();

    if ($user === false) {
        throw new Exception('User not found');
    }
?>
  <section id="editProfile">
  <style>
h1 {font-family: 'Bungee Spice', cursive;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Bungee+Spice&display=swap" rel="stylesheet">
<h1>Edit Profile</h1>
    <form action="../actions/action_edit_profile.php" method="POST">
      <input type="text" name="_Username" placeholder="Username" value="<?php echo $user["_Username"]; ?>" required>
      <input type="email" name="_Email" placeholder="Email" value="<?php echo $user['_Email']; ?>" required>
      <input type="text" name="_Fullname" placeholder="Full Name" value="<?php echo $user['_FullName']; ?>" required>
      <input type="password" name="_PasswordHash" placeholder="New Password" required>
      <input type="password" name="_CurrentPassword" placeholder="Current Password" required>
      <div id="buttonsedit">
      <button id="savechangesbutton" type="submit">Save Changes</button>
      <button id="logotbutton" type="submit" onclick="RedirectToLogin()">Logout</button>
      </div> 
    </form>
        <script>
          function RedirectToLogin(){
            window.location.href = "../actions/action_logout.php";
          }
        </script>
     </section>
<?php 
} 
?>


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
        <button type="submit" onclick="RedirectToWishlist()">Wishlist</button>
        <script>
          function RedirectToWishlist(){
            window.location.href = "../pages/wishlist.php";
          }
        </script>
        <button type="submit" onclick="RedirectToCart()">  Shopping Cart </button>
        <script>
          function RedirectToCart(){
            window.location.href = "../pages/cart.php";
          }
        </script>        
        <button type="submit" onclick="RedirectToProfile()">Profile</button>
        <script>
          function RedirectToProfile(){
            window.location.href = "../pages/profile.php";
          }
        </script>
</form>
    </header>  
<?php } ?>

<?php function shoppingCart_Header(){ ?>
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
        <button type="submit" onclick="RedirectToCheckout()">Checkout</button>
        <script>
          function RedirectToCheckout(){
            window.location.href = "../pages/checkout.php";
          }
        </script>
</form>
    </header>  
<?php } ?>

<?php function profile_Header(){ ?>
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
        <button type="submit" onclick="RedirectToMyItems()">My Items</button>
        <script>
          function RedirectToMyItems(){
            window.location.href = "../pages/my_items.php";
          }
        </script>
        <button type="submit" onclick="RedirectToAddItem()">Add Item</button>
        <script>
          function RedirectToAddItem(){
            window.location.href = "../pages/add_item.php";
          }
        </script>
        <button type="submit" onclick="RedirectToMyInquiries()">My messages</button>
        <script>
          function RedirectToMyInquiries(){
            window.location.href = "../pages/inquiries.php";
          }
        </script>
        <button type="submit" onclick="RedirectToSoldItems()">Sold Items</button>
        <script>
          function RedirectToSoldItems(){
            window.location.href = "../pages/sold_items.php";
          }
        </script>
        <button type="submit" onclick="RedirectToItemsTrade()">My trades</button>
        <script>
          function RedirectToItemsTrade(){
            window.location.href = "../pages/my_trades.php";
          }
        </script>

</form>
    </header>  
<?php } ?>



<?php function Checkout_Header(){ ?>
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
        <button type="submit" onclick="RedirectToCart()">  Shopping Cart </button>
        <script>
          function RedirectToCart(){
            window.location.href = "../pages/cart.php";
          }
        </script>    
    </header>
  </body>

<?php } ?>



<?php function drawAdminHeader() { ?>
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
        <button type="submit" onclick="RedirectToMyItems()">My Items</button>
        <script>
          function RedirectToMyItems(){
            window.location.href = "../pages/my_items.php";
          }
        </script>
        <button type="submit" onclick="RedirectToAddItem()">Add Item</button>
        <script>
          function RedirectToAddItem(){
            window.location.href = "../pages/add_item.php";
          }
        </script>
        <button type="submit" onclick="RedirectToMyInquiries()">My messages</button>
        <script>
          function RedirectToMyInquiries(){
            window.location.href = "../pages/inquiries.php";
          }
        </script>
        <button type="submit" onclick="RedirectToSoldItems()">Sold Items</button>
        <script>
          function RedirectToSoldItems(){
            window.location.href = "../pages/sold_items.php";
          }
        </script>
        <button type="submit" onclick="RedirectToAdmin()">Admin</button>
        <script>
          function RedirectToAdmin(){
            window.location.href = "../pages/admin.php";
          }
        </script>

</form>
    </header>  
<?php } ?>



<?php function drawFooter() { ?>
  <footer>
    <p>&copy; Hyper Style 2024</p>
  </footer>
  </body>
</html>
<?php } ?>

