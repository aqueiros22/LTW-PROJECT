<?php function drawHeader() {     ?>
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
        <button type="submit">Shopping cart</button>
        <button onclick="RedirectToLogin()">Login</button>
        <script>
          function RedirectToLogin(){
            window.location.href = "login.php";
          }
        </script>
      </form>
    </header>  
<?php } ?>

<?php function drawHeaderLogged() {     ?>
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
        <button type="submit">Shopping cart</button>
    </header>
<?php } ?>
