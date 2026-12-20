<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([trim($_POST['username'] ?? '')]);

    $user = $stmt->fetch();

    // Verify password
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login | Mindspace</title>
</head>
<body>

<h1>Mindspace</h1>
<h2>Login to Your Account</h2>

<p>Welcome back to Mindspace.</p>

<?php if ($error): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="post">

    <label>Username:</label><br>
    <input type="text" name="username" placeholder="Username"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Register</a></p>



</body>
</html>
