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
        <img id="logo" src="/images/logo.png"> <!-- And this line -->
        <p id ="lemma">Your style is in our products</p>
    </header>

    <main>
    <div class="login-container">
        <h3>Login</h3>
        <input type="text" placeholder="Username">
        <input type="password" placeholder="Password">
        <button type="submit">Login</button>
        <h3>Don't have an account?</h3>
        <button onclick="RedirectToRegister()">Register</button>
        <script>
          function RedirectToRegister(){
            window.location.href = "register.php";
          }
        </script>
</main>

  <footer>
    LTW Music Example &copy; 2022
  </footer>
</body>