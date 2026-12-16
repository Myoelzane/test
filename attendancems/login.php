<?php
session_start();
require_once 'db.php';

// Send already-authenticated staff straight to the dashboard.
if (isset($_SESSION['staff_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$fullName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullName !== '' && $password !== '') {
        $stmt = $pdo->prepare('SELECT staff_id, fullName, password, position FROM staff WHERE fullName = ?');
        $stmt->execute([$fullName]);
        $user = $stmt->fetch();

        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['staff_id'] = $user['staff_id'];
            $_SESSION['fullName'] = $user['fullName'];
            $_SESSION['position'] = $user['position'];

            header('Location: dashboard.php');
            exit();
        }

        $error = 'Invalid Full Name or Password.';
    } else {
        $error = 'Please enter both your full name and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Attendance Monitoring System</title>
    <link rel="stylesheet" href="login.css">
    <script src="login.js" defer></script>
</head>
<body>
    <main class="login-card">
        <h1>Attendance System Login</h1>

        <?php if ($error !== ''): ?>
            <p class="login-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form id="login-form" method="post" action="login.php">
            <div class="form-field">
                <label for="fullName">Full Name</label>
                <input
                    id="fullName"
                    type="text"
                    name="fullName"
                    value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-field">
                <label for="password">Password</label>
                <div class="password-field">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >
                    <button class="password-toggle" type="button" aria-controls="password" aria-pressed="false">Show</button>
                </div>
            </div>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>

