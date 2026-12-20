<?php
require 'connect.php';
require 'auth_check.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        $error = 'Invalid Resource ID.';
    } else {
        try {
            // Get the image filename before deleting the resource
            $stmt = $pdo->prepare(
                'SELECT ResourceImage FROM Resources WHERE ResourceID = ?'
            );
            $stmt->execute([$id]);

            $resource = $stmt->fetch();

            if (!$resource) {
                $error = 'Resource not found.';
            } else {

                // Delete the resource from the database
                $stmt = $pdo->prepare(
                    'DELETE FROM Resources WHERE ResourceID = ?'
                );
                $stmt->execute([$id]);

                // Delete the associated image if one exists
                if (!empty($resource['ResourceImage'])) {
                    $imagePath = __DIR__ . '/uploads/' .
                        basename($resource['ResourceImage']);

                    if (is_file($imagePath)) {
                        unlink($imagePath);
                    }
                }

                echo "<script>window.location.href = 'resources.php';</script>";
                exit;
            }

        } catch (PDOException $e) {
            $error = 'Unable to delete this resource.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Resource | Mindspace</title>
</head>
<body>

    <h1>Delete Resource</h1>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">

        <p>Enter the Resource ID you want to delete:</p>

        <input type="number" name="id" min="1" required>

        <button type="submit">Delete Resource</button>

    </form>

    <p><a href="resources.php">Back to Resources</a></p>

</body>
</html>
