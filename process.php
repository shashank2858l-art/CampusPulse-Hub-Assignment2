<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean(string $v): string {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

date_default_timezone_set('Asia/Kolkata');

$name      = clean($_POST["name"] ?? "");
$usn       = strtoupper(clean($_POST["usn"] ?? ""));
$dob       = clean($_POST["dob"] ?? "");
$gender    = clean($_POST["gender"] ?? "");
$email     = clean($_POST["email"] ?? "");
$mobile    = clean($_POST["mobile"] ?? "");
$address   = clean($_POST["address"] ?? "");
$course    = clean($_POST["course"] ?? "");
$semester  = clean($_POST["semester"] ?? "");
$interests = array_map('clean', is_array($_POST["interests"] ?? null) ? $_POST["interests"] : []);

$passCode = 'CP-' . strtoupper(substr(hash('crc32b', $usn . $email . microtime()), 0, 6));
$timeText = date('d M Y • h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Pass — <?= $passCode ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="ticket-wrap">
        <div class="ticket">
            <div class="ticket-main">
                <div class="ticket-top">
                    <span class="pill-tag dark">CAMPUSPULSE PASS</span>
                    <span class="pass-no"><?= $passCode ?></span>
                </div>
                <h1><?= $name ?></h1>
                <p class="ticket-usn"><?= $usn ?> &bull; <?= $course ?> &bull; <?= $semester ?> Semester</p>

                <div class="ticket-grid">
                    <div><span>DATE OF BIRTH</span><strong><?= $dob ?></strong></div>
                    <div><span>GENDER</span><strong><?= $gender ?></strong></div>
                    <div><span>EMAIL</span><strong><?= $email ?></strong></div>
                    <div><span>MOBILE</span><strong><?= $mobile ?></strong></div>
                    <div class="full"><span>ADDRESS</span><strong><?= $address ?></strong></div>
                    <div class="full">
                        <span>INTERESTS</span>
                        <strong><?= $interests ? implode('  •  ', $interests) : 'None selected' ?></strong>
                    </div>
                </div>
            </div>

            <div class="ticket-stub">
                <div class="stub-status">&#10003;</div>
                <p class="stub-label">CONFIRMED</p>
                <strong class="stub-branch"><?= $course ?></strong>
                <span class="stub-sem"><?= $semester ?> Sem</span>
                <p class="stub-time"><?= $timeText ?></p>
            </div>
        </div>

        <div class="ticket-actions no-print">
            <a href="index.php" class="btn-clear link">&larr; Register Another</a>
            <button onclick="window.print()" class="btn-pulse">Print Pass</button>
        </div>
    </div>
</body>
</html>
