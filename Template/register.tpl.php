<?php declare(strict_types = 1); ?>

<?php function drawRegister() { ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Register</title>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    </head>
    <body>
        <main>
            <div class="login-container">
                <h3>Register</h3>
                <input type="text" id="fullname" placeholder="Full Name">
                <input type="text" id="username" placeholder="Username">
                <input type="text" id="email" placeholder="Email">
                <input type="password" id="password" placeholder="Password">
                <button onclick="registerUser()">Register</button>
            </div>
        </main>

        <script>
            function registerUser() {
            INSERT INTO users (fullname, username, email, password) VALUES ('fullname', 'username', 'email', 'password');
            }
        </script>
    </body>
    </html>
<?php } ?>
