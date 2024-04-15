<?php declare(strict_types = 1); ?>

<?php function drawLogin() { ?>
    <!DOCTYPE html>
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
<?php } ?>