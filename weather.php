<?php
$title = "Weather & Climate";
$page = "weather";

// Sample data (not live weather)
$cities = [
    "Amman" => ["temp" => 18, "sky" => "Partly cloudy", "hum" => 55, "wind" => 12, "uv" => 3, "rain" => 10],
    "Irbid" => ["temp" => 16, "sky" => "Cloudy",        "hum" => 65, "wind" => 15, "uv" => 2, "rain" => 30],
    "Zarqa" => ["temp" => 19, "sky" => "Sunny",         "hum" => 48, "wind" => 14, "uv" => 4, "rain" => 5],
    "Aqaba" => ["temp" => 25, "sky" => "Sunny",         "hum" => 35, "wind" => 18, "uv" => 6, "rain" => 0],
];

$search = $_GET["city"] ?? "Amman";
$search = is_string($search) ? ucfirst(strtolower(trim($search))) : "Amman";
$found = isset($cities[$search]);
$city = $found ? $search : "Amman";
$w = $cities[$city];
$t = $w["temp"];
$place = (($_GET["place"] ?? "") === "outside") ? "outside" : "inside";

// Forecast chart points
$hours = ["6 AM", "9 AM", "12 PM", "3 PM", "6 PM", "9 PM", "12 AM", "3 AM"];
$diff  = [-6, -3, 1, 3, 0, -3, -5, -6];
$points = [];
foreach ($diff as $i => $d) {
    $points[] = [30 + $i * 62, 130 - ($d + 6) * 11];
}

// 7-day outlook: day, icon, high, low
$week = [
    ["Today", "🌤️", $t + 3, $t - 6], ["Sat", "☀️", $t + 4, $t - 5], ["Sun", "⛅", $t + 1, $t - 7],
    ["Mon", "🌧️", $t - 4, $t - 9],   ["Tue", "🌦️", $t - 1, $t - 9], ["Wed", "⛅", $t + 1, $t - 8],
    ["Thu", "☀️", $t + 3, $t - 6],
];

// Simple score: lose points when the weather is far from 21°C / 55% humidity
$score = max(0, min(100, 100 - abs($t - 21) * 4 - abs($w["hum"] - 55) - $w["uv"] * 2));
$verdict = $score >= 70 ? "Good day for plants" : "Take extra care today";

$impacts = [
    ["🌡️ Heat stress", $t > 28 ? 80 : ($t > 22 ? 50 : 20), "Watch leaves for drooping when it gets hot."],
    ["💧 Watering need", 100 - $w["hum"], "Check the soil before watering."],
    ["❄️ Cold risk", $t < 10 ? 80 : ($t < 17 ? 45 : 15), "Keep sensitive plants away from cold nights."],
    ["☀️ Sun intensity", $w["uv"] * 12, "Keep sensitive plants out of harsh midday sun."],
];

$advice = [
    "inside" => [
        ["☀️", "Light", "Place plants near a bright window, away from harsh midday sun."],
        ["💧", "Watering", "Water only when the top layer of soil is dry."],
        ["🌡️", "Temperature", "Keep plants away from heaters and cold drafts."],
        ["🌬️", "Air", "Open a window for fresh air when the weather is mild."],
    ],
    "outside" => [
        ["☀️", "Light", "Give shade during the strongest midday sun."],
        ["💧", "Watering", "Water early in the morning or in the evening."],
        ["🌡️", "Temperature", "Cover or move pots on cold nights."],
        ["🌬️", "Air", "Protect tall plants from strong wind."],
    ],
];

// Change the image names to match the files in your images folder
$plants = [
    "inside"  => [["Snake Plant", "snake-plant.png"], ["Golden Pothos", "golden-pothos.png"], ["Peace Lily", "peace-lily.png"], ["Monstera", "monstera.png"]],
    "outside" => [["Aloe Vera", "aloe-vera.png"], ["Echeveria", "echeveria.png"], ["Spider Plant", "spider-plant.png"], ["Rubber Plant", "rubber-plant.png"]],
];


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
        <h1>Weather &amp; Climate Analysis</h1>
        <p>See how today's weather affects your plants and what to do about it.</p>
    </div>
    <form class="search" method="get">
        <input type="search" name="city" list="cities" placeholder="Search for your city..." required>
        <datalist id="cities">
            <?php foreach ($cities as $name => $data): ?><option value="<?php echo $name; ?>"><?php endforeach; ?>
        </datalist>
        <input type="hidden" name="place" value="<?php echo $place; ?>">
        <button class="btn outline" type="submit">Search</button>
    </form>
</div>

<main>
    <?php if (!$found): ?><p class="error">City not found. Try Amman, Irbid, Zarqa or Aqaba.</p><?php endif; ?>

    <section class="now">
        <div>
            <p>📍 <?php echo $city; ?><br><?php echo date("l, j F"); ?></p>
            <p class="temp">🌤️ <?php echo $t; ?>°</p>
            <p><?php echo $w["sky"]; ?><br><small>Feels like <?php echo $t - 1; ?>° · High <?php echo $t + 3; ?>° · Low <?php echo $t - 6; ?>°</small></p>
        </div>
        <div class="grid three">
            <div class="metric">💧 Humidity<b><?php echo $w["hum"]; ?>%</b></div>
            <div class="metric">💨 Wind<b><?php echo $w["wind"]; ?> km/h</b></div>
            <div class="metric">🔆 UV index<b><?php echo $w["uv"]; ?></b></div>
            <div class="metric">☔ Rain chance<b><?php echo $w["rain"]; ?>%</b></div>
            <div class="metric">🌅 Sunrise<b>6:45 AM</b></div>
            <div class="metric">🌇 Sunset<b>4:50 PM</b></div>
        </div>
    </section>

    <div class="two wide">
        <section class="card">
            <h2>Today's forecast</h2>
            <p class="small">Temperature and rain chance through the day</p>
            <svg viewBox="0 0 494 190" width="100%">
                <polyline fill="none" stroke="#477B55" stroke-width="3" points="<?php foreach ($points as $p) echo $p[0] . ',' . $p[1] . ' '; ?>"/>
                <?php foreach ($points as $i => $p): ?>
                    <circle cx="<?php echo $p[0]; ?>" cy="<?php echo $p[1]; ?>" r="4" fill="#477B55"/>
                    <text x="<?php echo $p[0]; ?>" y="<?php echo $p[1] - 9; ?>" text-anchor="middle" font-size="13"><?php echo $t + $diff[$i]; ?>°</text>
                    <rect x="<?php echo $p[0] - 8; ?>" y="<?php echo 162 - $w["rain"] / 2 - 3; ?>" width="16" height="<?php echo $w["rain"] / 2 + 3; ?>" fill="#BCDFC5"/>
                    <text x="<?php echo $p[0]; ?>" y="182" text-anchor="middle" font-size="12"><?php echo $hours[$i]; ?></text>
                <?php endforeach; ?>
            </svg>
        </section>
        <section class="card">
            <h2>7-day outlook</h2>
            <table>
                <?php foreach ($week as [$day, $icon, $high, $low]): ?>
                    <tr>
                        <td><?php echo $day; ?></td>
                        <td><?php echo $icon; ?></td>
                        <td class="range"><div class="bar"><i style="margin-left:<?php echo max(0, ($low - $t + 10) * 5); ?>%; width:<?php echo ($high - $low) * 5; ?>%"></i></div></td>
                        <td><?php echo $high . "° / " . $low . "°"; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </div>

    <h2>How the weather affects your plants</h2>
    <div class="score-row">
        <div class="score">
            <b>Plant conditions</b>
            <div class="ring" style="--p:<?php echo $score; ?>"><span><?php echo $score; ?><small>out of 100</small></span></div>
            <b><?php echo $verdict; ?></b>
        </div>
        <div class="grid two-cols">
            <?php foreach ($impacts as [$name, $value, $text]): ?>
                <div class="card">
                    <span class="chip"><?php echo $value >= 40 ? "Medium" : "Low"; ?></span>
                    <b><?php echo $name; ?></b>
                    <div class="bar"><i style="width:<?php echo $value; ?>%"></i></div>
                    <p class="small"><?php echo $text; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row">
        <h2>Advice &amp; plants for your place</h2>
        <div class="toggle">
            <a <?php if ($place === "inside") echo 'class="on"'; ?> href="weather.php?city=<?php echo $city; ?>&amp;place=inside">🏠 Inside the house</a>
            <a <?php if ($place === "outside") echo 'class="on"'; ?> href="weather.php?city=<?php echo $city; ?>&amp;place=outside">🌳 Outside the house</a>
        </div>
    </div>
    <div class="grid four">
        <?php foreach ($advice[$place] as [$icon, $name, $text]): ?>
            <div class="card"><span class="big"><?php echo $icon; ?></span><h3><?php echo $name; ?></h3><p class="small"><?php echo $text; ?></p></div>
        <?php endforeach; ?>
    </div>

    <h3>Recommended <?php echo $place === "inside" ? "indoor" : "outdoor"; ?> plants</h3>
    <div class="grid four">
        <?php foreach ($plants[$place] as $i => [$name, $image]): ?>
            <div class="card center">
                <?php if ($i === 0): ?><span class="chip best">Best match</span><?php endif; ?>
                <?php if (file_exists(__DIR__ . "/images/" . $image)): ?>
                    <img class="plant" src="images/<?php echo $image; ?>" alt="<?php echo $name; ?>">
                <?php else: ?>
                    <div class="plant big">🪴</div>
                <?php endif; ?>
                <h3><?php echo $name; ?></h3>
                <a class="link" href="details.php">View Details</a>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="small center">Weather values are sample data for demonstration.</p>
</main>
<footer>&copy; <?php echo date("Y"); ?> Eco Pulse. All rights reserved.</footer>
</body>
</html>
