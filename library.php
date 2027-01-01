<?php
require_once "session.php";
require_once "db.php";

$search = trim($_GET["search"] ?? "");
$like = "%" . $search . "%";
$type = $_GET["plant-type"] ?? "";
$care = $_GET["care-level"] ?? "";
$sun = $_GET["sunlight"] ?? "";
$water = $_GET["watering"] ?? "";

$stmt = $conn->prepare("SELECT * FROM plants
    WHERE name LIKE ?
    AND (? = '' OR FIND_IN_SET(?, types))
    AND (? = '' OR care_level = ?)
    AND (? = '' OR sunlight = ?)
    AND (? = '' OR watering = ?)
    ORDER BY name");
$stmt->bind_param("sssssssss", $like, $type, $type, $care, $care, $sun, $sun, $water, $water);
$stmt->execute();
$plants = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        label { font-size: 20px; }
    </style>
</head>
<body>
    
    <?php include "header.php"; ?>

    <div class="library-header">
        <div><h1 style="color: #1d2e22;">Explore Our Plant Library!</h1>
        <p>Discover different plants and learn how to care for them.</p>
        </div>
        <form class="search-box" method="get">
            <input type="text" name="search" form="filters" size="70" placeholder="Search for a plant..." value="<?php echo htmlspecialchars($search); ?>">
            <input type="submit" form="filters" value="Search">
        </form>
    </div><hr>
    <div class="library" >
    <aside style="border: 1px solid #ccc; padding: 20px; margin: 20px;">
        <form method="get" id="filters">
            <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center; ">
            <h3 style="font-size: 20px;">Filter by:</h3>
            <input type="reset" value="Clear Filters">
        </div>
            <br><br>
            <label for="plant-type">Plant Type:</label><br>
            <select id="plant-type" name="plant-type">
                <option value=""></option>
                <option value="indoor">Indoor</option>
                <option value="outdoor">Outdoor</option>
                <option value="succulent">Succulent</option>
                <option value="flowering">Flowering</option>
                <option value="herb">Herb</option>
            </select><br><br>

            <label for="care-level">Care Level:</label><br>
            <select id="care-level" name="care-level">
                <option value=""></option>
                <option value="easy">Easy</option>
                <option value="moderate">Moderate</option>
                <option value="difficult">Difficult</option>
            </select><br><br>

            <label for="sunlight">Sunlight Requirements:</label><br>
            <select id="sunlight" name="sunlight">
                <option value=""></option>
                <option value="Low Light">Low Light</option>
                <option value="Indirect Light">Indirect Light</option>
                <option value="Direct Sunlight">Direct Sunlight</option>
            </select><br><br>

            <label for="watering">Water Requirements:</label><br>
            <select id="watering" name="watering">
                <option value=""></option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select><br><br>

            <input type="submit" value="Apply Filters">


        </form>
    </aside>

    <div class="plant-grid">
    <?php if (!$plants): ?><p>No plants found.</p><?php endif; ?>
    <?php foreach ($plants as $plant): ?>
        <div class="plant-card">
            <img src="images/<?php echo htmlspecialchars($plant["image"]); ?>" alt="<?php echo htmlspecialchars($plant["name"]); ?>">
            <h3><?php echo htmlspecialchars($plant["name"]); ?></h3>
            <p><?php echo htmlspecialchars(ucwords(str_replace(",", " · ", $plant["types"]))); ?></p>
            <a href="details.php?id=<?php echo $plant["id"]; ?>">View Details</a>
        </div>
    <?php endforeach; ?>
    </div>
    </div>
    <?php include "footer.php"; ?>
</body>
</html>