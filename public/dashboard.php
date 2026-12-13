<?php
declare(strict_types=1);

// ITCS333 A6 - Protected dashboard
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></p>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
