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
      </form>
    </header>
  
    <main>
      <h3>Featured Products</h3>
      <div class="grid-container">
        <div class="item">
          <a href="Pages/item.php?id=1"><img src="images/item1.png" alt="Item 1"></a>
          <p>Nike T-shirt</p>
          <p>Price: 10$</p>
          <button type="submit">Add to cart</button>
        </div>
        <div class="item">
          <img src="images/item2.png" alt="Item 2">
          <p>Addidas Sweater</p>
          <p>Price: 20$</p>
          <button type="submit">Add to cart</button>
        </div>
        <div class="item">
          <img src="images/item3.png" alt="Item 3">
          <p>Tênis New Balance</p>
          <p>Price: 30$</p>
          <button type="submit">Add to cart</button>
        </div>
    </main>

    <footer>
      LTW Music Example &copy; 2022
    </footer>
  </body>
</html>