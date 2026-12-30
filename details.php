<?php
require_once "session.php";
require_once "db.php";

$id = (int) ($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM plants WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$plant = $stmt->get_result()->fetch_assoc();

if (!$plant) {
    header("Location: library.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eco Pulse | Plant Details</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f7f8f2;
    color: #344638;
}


.container {
    max-width: 1100px;
    margin: 45px auto;
    padding: 20px;
}

.back {
    display: inline-block;
    margin-bottom: 25px;
    color: #54845c;
    text-decoration: none;
    font-weight: bold;
}

.plant-section {
    display: flex;
    gap: 45px;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 5px 20px #00000008;
}

.plant-image {
    width: 45%;
    min-height: 370px;
    object-fit: cover;
    border-radius: 15px;
}

.plant-info {
    flex: 1;
    padding: 15px 0;
}

.tag {
    background: #e5f0df;
    color: #4b8053;
    padding: 8px 15px;
    border-radius: 20px;
    display: inline-block;
    font-size: 13px;
}

h1 {
    font-size: 36px;
    margin: 20px 0 8px;
    color: #315c3b;
}

.scientific {
    color: #888;
    font-style: italic;
    margin-bottom: 20px;
}

.description {
    line-height: 1.8;
    color: #66736a;
    margin-bottom: 25px;
}

h2 {
    color: #365e40;
    margin-bottom: 20px;
}

.details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 20px;
}

.detail-card {
    background: #f3f7ef;
    padding: 18px;
    border-radius: 12px;
}

.detail-card h3 {
    font-size: 14px;
    margin-bottom: 10px;
    color: #71936d;
}

.detail-card p {
    font-size: 15px;
    font-weight: bold;
}


.care {
    margin-top: 35px;
    background: white;
    padding: 30px;
    border-radius: 18px;
}

.care-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.care-item {
    background: #f4f7f0;
    padding: 22px;
    border-radius: 12px;
}

.care-item h3 {
    margin: 12px 0;
    color: #47744c;
}

.care-item p {
    font-size: 14px;
    line-height: 1.7;
    color: #69766c;
}

@media(max-width: 750px) {
    .plant-section {
        flex-direction: column;
    }

    .plant-image {
        width: 100%;
        min-height: 280px;
    }

    .care-list {
        grid-template-columns: 1fr;
    }

    nav a {
        margin-left: 8px;
        font-size: 12px;
    }

    h1 {
        font-size: 28px;
    }
}
</style>
</head>

<body>


<?php include "header.php"; ?>

<div class="container">

    <a href="./library.php" class="back">
        ← Back to Plant Library
    </a>

    <section class="plant-section">

        <img class="plant-image" style="object-fit: contain;"
        src="images/<?php echo htmlspecialchars($plant["image"]); ?>"
        alt="<?php echo htmlspecialchars($plant["name"]); ?>">

        <div class="plant-info">

            <span class="tag"><?php echo htmlspecialchars(ucwords(str_replace(",", " · ", $plant["types"]))); ?></span>

            <h1><?php echo htmlspecialchars($plant["name"]); ?></h1>

            <p class="scientific">
                <?php echo htmlspecialchars($plant["scientific_name"]); ?>
            </p>

            <p class="description"><?php echo htmlspecialchars($plant["description"] ?? ""); ?></p>

            <h2>Plant Information</h2>

            <div class="details">

                <div class="detail-card">
                    <h3>☀ Sunlight</h3>
                    <p><?php echo htmlspecialchars($plant["sunlight"]); ?></p>
                </div>

                <div class="detail-card">
                    <h3>💧 Water</h3>
                    <p><?php echo htmlspecialchars(ucfirst($plant["watering"])); ?> Water</p>
                </div>

                <div class="detail-card">
                    <h3>🌡 Temperature</h3>
                    <p><?php echo htmlspecialchars($plant["temperature"]); ?></p>
                </div>

                <div class="detail-card">
                    <h3>🌱 Difficulty</h3>
                    <p><?php echo htmlspecialchars(ucfirst($plant["care_level"])); ?></p>
                </div>

            </div>

        </div>
    </section>

    <!-- Benefits -->
    <section class="care">

        <h2>Plant Benefits 🌿</h2>

        <p class="description">
            A decorative indoor plant that adds natural
            beauty and greenery to your living space.
            It is also known for being easy to maintain.
        </p>

    </section>

     
    <section class="care">

        <h2>How to Care for Your Plant</h2>

        <div class="care-list">

            <div class="care-item">
                <div style="font-size:30px;">☀️</div>
                <h3>Sunlight</h3>
                <p>
                    Place the plant in indirect sunlight.
                    It can tolerate low-light conditions.
                </p>
            </div>

            <div class="care-item">
                <div style="font-size:30px;">💧</div>
                <h3>Watering</h3>
                <p>
                    Water only when the soil becomes dry.
                    Avoid overwatering.
                </p>
            </div>

            <div class="care-item">
                <div style="font-size:30px;">🌱</div>
                <h3>Maintenance</h3>
                <p>
                    Remove dry leaves and keep the plant
                    in well-draining soil.
                </p>
            </div>

        </div>

    </section>

</div>

<?php include "footer.php"; ?>

</body>
</html>