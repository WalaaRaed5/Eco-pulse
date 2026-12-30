<?php require_once "session.php"; ?>
<?php
$error = "";
$success = "";
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter your name and a valid email.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        require "db.php";
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hash);
        try {
            $stmt->execute();
            $success = "Account created successfully.";
            $name = "";
            $email = "";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            $error = "This email is already registered.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Eco puLse - Create Account</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="signup-page">

 
    <header class="Navbar">
        
        <img src="./images/eco-pulse-logo-hq.png" height="40px" alt="Logo">
        
        <nav id="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="./identify.php">Identify</a></li>
            <li><a href="./library.php">Plants</a></li>
            <li><a href="./weather.php">Weather</a></li>
        </nav>

        <?php include "account.php"; ?>
    </header>

  <main class="auth-wrapper">
    <section class="welcome-box">
      <h1>Join Eco Pulse!</h1>
      <p>Create your account to track indoor air quality and get personalized plant recommendations.</p>
    </section>

    <section class="auth-card">
      <form class="register-form" method="post">
        <?php if ($error): ?><p style="color: #a33;"><?php echo $error; ?></p><?php endif; ?>
        <?php if ($success): ?><p style="color: #327541;"><?php echo $success; ?> <a href="./login2.php">Log in</a></p><?php endif; ?>

        <input type="text" name="name" placeholder="Your Name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>" required />
        <input type="email" name="email" placeholder="Email Address" maxlength="150" value="<?php echo htmlspecialchars($email); ?>" required />
        <input type="password" name="password" placeholder="Password" minlength="8" required />
        <input type="password" name="confirm" placeholder="Confirm Password" minlength="8" required />

        <button type="submit" class="btn-submit">Create Account</button>

        <div class="divider">
          <span>OR</span>
        </div>

        <div class="social-buttons">
          <button type="button" class="social-btn google-btn">
            <i class="fa-brands fa-google"></i>
            <span>Continue with Google</span>
          </button>

          <button type="button" class="social-btn facebook-btn">
            <i class="fa-brands fa-facebook-f"></i>
            <span>Continue with Facebook</span>
          </button>
        </div>
      </form>
    </section>
  </main>
</body>
</html>