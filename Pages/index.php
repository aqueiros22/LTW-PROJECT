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
        <button type="submit">Shopping cart</button>
        <button onclick="RedirectToLogin()">Login</button>
        <script>
          function RedirectToLogin(){
            window.location.href = "Pages/login.php";
          }
        </script>
        <button type="submit">Register</button>
      </form>
    </header>
  
    <main>
      <h3>Featured Products</h3>
      <div class="grid-container">
        <div class="item">
          <img src="images/item1.jpg" alt="Item 1">
          <p>Nike T-shirt</p>
          <p>Price: 10$</p>
          <button type="submit">Add to cart</button>
        </div>
        <div class="item">
          <img src="images/item2.jpg" alt="Item 2">
          <p>Item 2</p>
          <p>Price: 20$</p>
          <button type="submit">Add to cart</button>
        </div>
        <div class="item">
          <img src="images/item3.jpg" alt="Item 3">
          <p>Item 3</p>
          <p>Price: 30$</p>
          <button type="submit">Add to cart</button>
        </div>
    </main>

    <footer>
      LTW Music Example &copy; 2022
    </footer>
  </body>
</html>