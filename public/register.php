<?php
declare(strict_types=1);

// ITCS333 A6 - Registration page
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        if (user_create($username, $password)) {
            header('Location: login.php');
            exit;
        }
    }

    echo 'Registration failed';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    <form method="post" action="register.php">
        <input type="hidden" name="csrf"
               value="<?= csrf_token() ?>">

        <label>Username
            <input name="username" required>
        </label><br>

        <label>Password
            <input type="password" name="password" required>
        </label><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>
