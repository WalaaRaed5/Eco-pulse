<?php require_once "session.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Pulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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

    <section id="main-fun">

        <video class="hero-video" autoplay muted loop playsinline>
        <source src="./images/main background.mp4" type="video/mp4">
        </video>
         <div class="hero-overlay"></div>
        <div class="hero-content">

            <h1 style="color: #327541; font-size: 50px;">Welcome to Eco Pulse</h1>
            <p>
                Identify plants, explore their details,
                and learn how to care for them.
            </p>

            <div class="hero-buttons">
                
                <a href="./identify.php" class="btn identify-btn">
                    Identify Plant
                </a>

                <a href="./library.php" class="btn explore-btn">
                    Explore Plants
                </a>
            </div>

        </div>

    </section>

    <footer>
        <p>&copy; 2026 Eco Pulse. All rights reserved.</p>
    </footer>
    
</body>
</html>