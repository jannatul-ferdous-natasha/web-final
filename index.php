<?php
session_start();
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank Management</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../script.js" defer></script>
</head>
<body>
<div class="main">
    <div class="left">
        <div class="logo">🩸 Blood Bank<small>Management</small></div>
        <h1>Blood Bank<br>Management</h1>
        <hr>
        <p>Streamline donations, inventory, and requests with our comprehensive healthcare platform.</p>
        <div class="features">
            <div class="feature"><span>💧</span><small>Donations</small></div>
            <div class="feature"><span>🏥</span><small>Inventory</small></div>
            <div class="feature"><span>📋</span><small>Requests</small></div>
            <div class="feature"><span>✚</span><small>Safe &amp; Secure</small></div>
        </div>
        <button id="getStarted">Get Started</button>
        <div class="blood">✚</div>
    </div>
    <div class="right">
        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=1000" alt="Doctor">
    </div>
</div>
</body>
</html>
