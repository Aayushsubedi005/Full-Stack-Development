
<?php
require 'session_config.php';
require 'connect.php';
// Search and filter values
$search = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

// Only allow PDF or Video filters
if (!in_array($filter, ['', 'PDF', 'Video'], true)) {
    $filter = '';
}

// Pagination settings
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build search conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'ResourceTitle LIKE ?';
    $params[] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'ResourceType = ?';
    $params[] = $filter;
}

$whereSQL = '';

if (!empty($where)) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}

// Count matching resources
$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Resources' . $whereSQL
);

$countStmt->execute($params);
$totalResources = $countStmt->fetchColumn();

// Calculate total pages
$totalPages = max(1, ceil($totalResources / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

// Retrieve resources for current page
$sql = 'SELECT * FROM Resources' . $whereSQL .
       ' ORDER BY ResourceID LIMIT ? OFFSET ?';

$stmt = $pdo->prepare($sql);

$position = 1;

foreach ($params as $param) {
    $stmt->bindValue($position, $param, PDO::PARAM_STR);
    $position++;
}

$stmt->bindValue($position, $perPage, PDO::PARAM_INT);
$stmt->bindValue($position + 1, $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

// Preserve search and filter when changing pages
$queryString = http_build_query([
    'q' => $search,
    'filter' => $filter
]);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Study Resources | Mindspace</title>
</head>
<body>

    <h1>Mindspace - Study Resources</h1>

    <p><a href="add.php">Add New Resource</a></p>

    <!-- Search and Filter Form -->
    <form method="get">

        <input type="text" name="q"
               placeholder="Search resources..."
               value="<?= htmlspecialchars($search) ?>">

        <select name="filter">
            <option value="">All Types</option>

            <option value="PDF"
                <?= $filter === 'PDF' ? 'selected' : '' ?>>
                PDF
            </option>

            <option value="Video"
                <?= $filter === 'Video' ? 'selected' : '' ?>>
                Video
            </option>
        </select>

        <button type="submit">Search</button>

        <a href="resources.php">Reset</a>

    </form>

    <p>
        Total Resources Found: <?= $totalResources ?>
    </p>

    <!-- Resources Table -->
    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Type</th>
            <th>Resource URL</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($resources as $row): ?>

            <tr>

                <td>
                    <?= htmlspecialchars($row['ResourceID']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['ResourceTitle']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['ResourceType']) ?>
                </td>

                <td>
                    <?php if (!empty($row['ResourceURL'])): ?>
                        <a href="<?= htmlspecialchars($row['ResourceURL']) ?>"
                           target="_blank" rel="noopener noreferrer">
                            Open Resource
                        </a>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if (!empty($row['ResourceImage'])): ?>

                        <img
                            src="uploads/<?= htmlspecialchars($row['ResourceImage']) ?>"
                            width="100"
                            alt="Resource Image">

                    <?php else: ?>

                        No Image

                    <?php endif; ?>
                </td>

                <td>

                    <a href="edit.php?id=<?= $row['ResourceID'] ?>">
                        Edit
                    </a>

                    <form action="delete.php" method="post"
                          onsubmit="return confirm('Are you sure you want to delete this resource?');">

                        <input type="hidden" name="id"
                               value="<?= $row['ResourceID'] ?>">

                        <button type="submit">Delete</button>

                    </form>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <?php if (empty($resources)): ?>
        <p>No resources found.</p>
    <?php endif; ?>

    <!-- Pagination -->
    <p>
        Page <?= $page ?> of <?= $totalPages ?>
    </p>

    <?php if ($page > 1): ?>

        <a href="?<?= $queryString ?>&page=<?= $page - 1 ?>">
            Previous
        </a>

    <?php endif; ?>

    <?php if ($page < $totalPages): ?>

        <a href="?<?= $queryString ?>&page=<?= $page + 1 ?>">
            Next
        </a>

    <?php endif; ?>

</body>
</html>
