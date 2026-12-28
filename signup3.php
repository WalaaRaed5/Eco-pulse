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
            <li><a href="index.html">Home</a></li>
            <li><a href="./identify.php">Identify</a></li>
            <li><a href="./library.html">Plants</a></li>
            <li><a href="./weather.php">Weather</a></li>
        </nav>

        <a href="./login2.php" class="nav-login">Login</a>
    </header>

  <main class="auth-wrapper">
    <section class="welcome-box">
      <h1>Join Eco Pulse!</h1>
      <p>Create your account to track indoor air quality and get personalized plant recommendations.</p>
    </section>

    <section class="auth-card">
      <form class="register-form">
        <input type="text" placeholder="Your Name" required />
        <input type="email" placeholder="Email Address" required />
        <input type="password" placeholder="Password" required />
        <input type="password" placeholder="Confirm Password" required />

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