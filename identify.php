<?php
$title = "Identify Plant";
$page = "identify";
$error = "";
$preview = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $file = $_FILES["photo"] ?? null;

    if (!$file || $file["error"] !== UPLOAD_ERR_OK) {
        $error = "Please choose an image (max 10MB).";
    } elseif ($file["size"] > 10 * 1024 * 1024) {
        $error = "The image must be smaller than 10MB.";
    } else {
        $info = getimagesize($file["tmp_name"]);
        if ($info === false || !in_array($info["mime"], ["image/jpeg", "image/png"])) {
            $error = "Only PNG or JPG images are allowed.";
        } else {
            $preview = "data:" . $info["mime"] . ";base64," . base64_encode(file_get_contents($file["tmp_name"]));
        }
    }
}

require_once "session.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Pulse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="tool-page">
    <?php include "header.php"; ?>

<div class="banner">
    <div>
        <h1>Identify Your Plant</h1>
        <p>Take a photo of your plant and find out what it is and how to care for it.</p>
    </div>
</div>

<main>
    <div class="two">
        <form class="card upload" method="post" enctype="multipart/form-data">
            <h2>Upload a photo</h2>
            <p class="small">Take a new photo or choose one from your device.</p>

            <label class="drop">
                <span class="big">📷</span>
                <b>Drag &amp; drop your photo here</b>
                <span class="small">PNG or JPG, one plant per photo</span>
                <input type="file" name="photo" accept="image/png,image/jpeg" required>
            </label>

            <button class="btn" type="submit">Identify Plant</button>
            <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>

            <div class="tips">
                <b>For the best result</b>
                <ul>
                    <li>Take the photo in good light</li>
                    <li>Get close to the leaves or flowers</li>
                    <li>Keep only one plant in the frame</li>
                </ul>
            </div>
        </form>

        <section class="card result">
            <?php if ($preview): ?>
                <img class="preview" src="<?php echo $preview; ?>" alt="Your plant">
                <h2>Snake Plant</h2>
                <p class="small"><em>Demo result, not a real identification.</em></p>
                <p>Indirect light. Water only when the soil is dry. Easy care.</p>
                <a class="link" href="details.php">View Details</a>
            <?php else: ?>
                <span class="big">🌱</span>
                <b>Your result will appear here</b>
                <p class="small">Add a photo of your plant and press "Identify Plant".</p>
            <?php endif; ?>
        </section>
    </div>

    <h2 class="center">How it works</h2>
    <div class="grid three">
        <div class="card center"><span class="num">1</span><h3>Take a photo</h3><p class="small">Snap your plant or upload a photo you already have.</p></div>
        <div class="card center"><span class="num">2</span><h3>We analyze it</h3><p class="small">Your photo is analyzed to find out which plant it is.</p></div>
        <div class="card center"><span class="num">3</span><h3>Get the details</h3><p class="small">See the plant's name, info and how to care for it.</p></div>
    </div>
</main>
<footer>&copy; <?php echo date("Y"); ?> Eco Pulse. All rights reserved.</footer>
</body>
</html>
