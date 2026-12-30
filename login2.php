<?php
session_start();
$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    require "db.php";
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: index.html");
        exit;
    }

    $error = "Incorrect email or password.";
}
?>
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
        <form method="post">
            <?php if ($error): ?><p style="color: #a33;"><?php echo $error; ?></p><?php endif; ?>
            <div class="login-heading">
                <h1>Welcome back!</h1>
                <p>Log in to identify plants and keep track of how to care for them.</p>
            </div>
            <div class="login-field">
                <label for="Email">Email:</label>
                <input type="email" id="Email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>" required>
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