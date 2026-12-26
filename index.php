<?php
// Prajwal - CampusPulse Bento-Card Registration Hub
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusPulse — Student Registration Hub</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="hub">
        <header class="hero">
            <div>
                <span class="pill-tag">CAMPUSPULSE 2026</span>
                <h1>Student Registration Hub</h1>
                <p>Pick your branch, complete the cards, and grab your confirmation pass. &bull; By Prajwal</p>
            </div>
            <div class="meter-box">
                <div class="meter-top">
                    <span>Completion</span>
                    <strong id="meterPct">0%</strong>
                </div>
                <div class="meter-track"><div class="meter-bar" id="meterBar"></div></div>
            </div>
        </header>

        <form action="process.php" method="POST" id="pulseForm" novalidate>
            <div class="bento-grid">
                <!-- Card 1: Identity -->
                <section class="bento-card">
                    <div class="card-head"><span class="num">01</span><h2>Identity</h2></div>

                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="e.g. Prajwal K" class="track" required>

                    <label for="usn">USN *</label>
                    <input type="text" id="usn" name="usn" placeholder="1PR23CS061" maxlength="12" class="track" required>

                    <label for="dob">Date of Birth *</label>
                    <input type="date" id="dob" name="dob" class="track" required>

                    <label>Gender *</label>
                    <div class="chip-row">
                        <label class="chip-opt"><input type="radio" name="gender" value="Male" class="track" required><span>Male</span></label>
                        <label class="chip-opt"><input type="radio" name="gender" value="Female" class="track"><span>Female</span></label>
                        <label class="chip-opt"><input type="radio" name="gender" value="Other" class="track"><span>Other</span></label>
                    </div>
                </section>

                <!-- Card 2: Contact -->
                <section class="bento-card">
                    <div class="card-head"><span class="num violet">02</span><h2>Contact</h2></div>

                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="you@campuspulse.in" class="track" required>

                    <label for="mobile">Mobile Number *</label>
                    <input type="tel" id="mobile" name="mobile" placeholder="10-digit mobile" maxlength="10" class="track" required>

                    <label for="address">Current Address *</label>
                    <textarea id="address" name="address" rows="4" placeholder="Flat / Street / City / PIN" class="track" required></textarea>
                </section>

                <!-- Card 3: Branch & Semester -->
                <section class="bento-card span-2">
                    <div class="card-head"><span class="num coral">03</span><h2>Programme &amp; Semester</h2></div>

                    <label>Select Branch *</label>
                    <div class="chip-row big">
                        <?php foreach (['CSE', 'AIML', 'ISE', 'ECE', 'ME', 'CIVIL'] as $br): ?>
                            <label class="chip-opt">
                                <input type="radio" name="course" value="<?= $br ?>" class="track" required>
                                <span><?= $br ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <label>Select Semester *</label>
                    <div class="chip-row">
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <?php $suf = $i === 1 ? 'st' : ($i === 2 ? 'nd' : ($i === 3 ? 'rd' : 'th')); ?>
                            <label class="chip-opt">
                                <input type="radio" name="semester" value="<?= $i . $suf ?>" class="track" required>
                                <span><?= $i . $suf ?> Sem</span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </section>

                <!-- Card 4: Campus Interests -->
                <section class="bento-card span-2 soft">
                    <div class="card-head"><span class="num amber">04</span><h2>Interests &amp; Activities (optional)</h2></div>
                    <div class="chip-row">
                        <?php foreach (['Hackathons', 'Robotics', 'Design', 'Music', 'Sports', 'Photography', 'Public Speaking'] as $int): ?>
                            <label class="chip-opt multi">
                                <input type="checkbox" name="interests[]" value="<?= $int ?>">
                                <span><?= $int ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="submit-bar">
                <p id="pulseError" class="pulse-err"></p>
                <div class="btns">
                    <button type="reset" class="btn-clear">Reset All</button>
                    <button type="submit" class="btn-pulse">Claim Registration Pass &rarr;</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
