<?php
require 'session_config.php';
$stmt = $pdo->query('SELECT * FROM Products ORDER BY ProductID');
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Products</title>
</head>
<body>
    <h1>Products</h1>
    <table>
        <tr><th>Name</th><th>Price</th></tr>
        <?php foreach ($products as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['ProductName']) ?></td>
                <td><?= htmlspecialchars($row['Price']) ?></td>
            </tr>
        <?php endforeach; ?>
          </table>
</body>
</html>


