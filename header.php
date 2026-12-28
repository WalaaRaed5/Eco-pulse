<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Pulse | <?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="pages.css">
</head>
<body>
<header>
    <a href="index.html"><img class="logo" src="images/eco-pulse-logo-hq.png" alt="Eco Pulse"></a>
    <nav>
        <a href="index.html">Home</a>
        <a href="identify.php" <?php if ($page === "identify") echo 'class="active"'; ?>>Identify</a>
        <a href="library.html">Plants</a>
        <a href="weather.php" <?php if ($page === "weather") echo 'class="active"'; ?>>Weather</a>
    </nav>
    <a class="login" href="login2.php">Login</a>
</header>
