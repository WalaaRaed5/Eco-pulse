<?php require_once "session.php"; ?>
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
            <li><a href="index.php">Home</a></li>
            <li><a href="./identify.php">Identify</a></li>
            <li><a href="./library.php">Plants</a></li>
            <li><a href="./weather.php">Weather</a></li>
        </nav>

        <?php include "account.php"; ?>
    </header>

    <div class="library-header">
        <div><h1 style="color: #1d2e22;">Explore Our Plant Library!</h1>
        <p>Discover different plants and learn how to care for them.</p>
        </div>
        <div class="search-box">
            <input type="text" placeholder="Search for a plant..." size="70px" >
            <input type="submit" value="Search">
            
        </div>
    </div><hr>
    <div class="library" >
    <aside style="border: 1px solid #ccc; padding: 20px; margin: 20px;">
        <form method="GET">
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; ">
            <h3>Filter by:</h3>
            <input type="reset" value="Clear Filters">
        </div>
            <br><br>
            <label for="plant-type">Plant Type:</label><br>
            <select id="plant-type" name="plant-type">
                <option value="">--Select--</option>
                <option value="indoor">Indoor</option>
                <option value="outdoor">Outdoor</option>
                <option value="succulent">Succulent</option>
                <option value="flowering">Flowering</option>
                <option value="herb">Herb</option>
            </select><br><br>

            <label for="care-level">Care Level:</label><br>
            <select id="care-level" name="care-level">
                <option value="">--Select--</option>
                <option value="easy">Easy</option>
                <option value="moderate">Moderate</option>
                <option value="difficult">Difficult</option>
            </select><br><br>

            <label for="sunlight">Sunlight Requirements:</label><br>
            <select id="sunlight" name="sunlight">
                <option value="">--Select--</option>
                <option value="Low Light">Low Light</option>
                <option value="Indirect Light">Indirect Light</option>
                <option value="Direct Sunlight">Direct Sunlight</option>
            </select><br><br>

            <label for="watering">Water Requirements:</label><br>
            <select id="watering" name="watering">
                <option value="">--Select--</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select><br><br>

            <input type="submit" value="Apply Filters">


        </form>
    </aside>

    <div class="plant-grid">

    <div class="plant-card">
        <img src="./images/Echeveria.png" >
         <h3>Echeveria</h3>
    <p>Succulent</p>
    <a href="#">View Details</a>
    </div>
    <div class="plant-card">
        <img src="./images/Golden-Pothos.png" >
         <h3>Golden Pothos</h3>
        <p>Indoor Plant</p>
        <a href="#">View Details</a>
    </div>
    <div class="plant-card">
        <img src="./images/Peace-Lily.png" height="200px">
         <h3>Peace Lily</h3>
        <p>Indoor · Flowering</p>
        <a href="#">View Details</a>
    </div>
    <div class="plant-card">
        <img src="./images/Snake-Plant.png" height="200px">
        <h3>Snake Plant</h3>
        <p>Indoor Plant</p>
        <a href="./details.php">View Details</a>
    </div>
    <div class="plant-card">
        <img src="./images/monstera.png" height="200px">
        <h3>Monstera</h3>
        <p>Indoor Plant</p>
        <a href="#">View Details</a>
    </div>
    </div>
    </div>
</body>
</html>