<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="Navbar">
        
        <img src="./images/eco-pulse-logo-hq.png" height="40px" alt="Logo">
        
        <nav id="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="./identify.php">Identify</a></li>
            <li><a href="./library.html">Plants</a></li>
            <li><a href="./weather.php">Weather</a></li>
        </nav>

        <a href="./login2.php" class="nav-login">Login</a>
    </header>

<div class="login-container">
    <main>
        <form action="login.php" method="post">
            <div class="login-heading">
                <h1>Welcome back!</h1>
                <p>Log in to identify plants and keep track of how to care for them.</p>
            </div>
            <div class="login-field">
                <label for="Email">Email:</label>
                <input type="email" id="Email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="login-field">
                <label for="Password">Password:</label>
                <input type="password" id="Password" name="password" placeholder="Enter your password" required>
            </div>
            <input type="submit" value="Login">
            <p class="signup-hint">Don't have an account? <a href="./signup3.php">Create one</a></p>
        </form>
    </main>
    <aside>
        <div class="login-aside-text">
            <img src="./images/eco-pulse-logo-hq.png" height="64px" alt="Logo">
            <h3>Feel the Pulse of Nature</h3>
            <p>Discover plants, explore their beauty, and learn how to care for them.</p>
        </div>
        <img class="login-aside-plant" src="./images/monstera.png" alt="Monstera plant">
    </aside>
</div>
</body>
</html>