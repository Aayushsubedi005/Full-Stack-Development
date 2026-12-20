<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {

        // Check if username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {

            // Hash the password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register | Mindspace</title>
</head>
<body>

<h1>Mindspace</h1>
<h2>Create an Account</h2>

<p>Register to access your learning resources.</p>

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

    <button type="submit">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>



</body>
</html>
