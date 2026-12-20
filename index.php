<?php
require 'session_config.php';
require 'connect.php';
// Search, filter and pagination
$search = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

if (!in_array($filter, ['', 'PDF', 'Video'], true)) {
    $filter = '';
}

$perPage = 10;

// Build SQL conditions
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

$whereSQL = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count resources
$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Resources' . $whereSQL
);
$countStmt->execute($params);

$totalResources = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalResources / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

// Fetch resources
$sql = 'SELECT ResourceID, ResourceTitle, ResourceType,
               ResourceURL, ResourceImage
        FROM Resources' . $whereSQL .
        ' ORDER BY ResourceID DESC LIMIT ? OFFSET ?';

$stmt = $pdo->prepare($sql);

$position = 1;

foreach ($params as $param) {
    $stmt->bindValue($position++, $param, PDO::PARAM_STR);
}

$stmt->bindValue($position++, $perPage, PDO::PARAM_INT);
$stmt->bindValue($position, $offset, PDO::PARAM_INT);

$stmt->execute();
$resources = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mindspace | Where Curiosity Meets Possibility</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>MINDSPACE</h1>
    <p>Where Curiosity Meets Possibility</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
    <a href="add.php">Add Resource</a>
    <a href="resources.php">Manage Resources</a>
    <a href="#contact">Contact</a>
    <?php if (isset($_SESSION['user_id'])): ?>

    <a href="logout.php">Logout</a>

<?php else: ?>

    <a href="login.php">Login</a>
    <a href="register.php">Register</a>

<?php endif; ?>
</nav>

<main>

    <!-- HOME SECTION -->
    <section id="home" class="welcome">

        <h2>Welcome to Mindspace</h2>

        <p>
            Welcome to Mindspace, where curiosity meets possibility.
            Explore new subjects, develop your skills and discover
            learning resources that help you grow.
        </p>

    </section>


    <!-- COURSES SECTION -->
    <section id="courses">

        <h2>Featured Courses</h2>

        <div class="course-container">

            <article class="course-card">
                <h3>🌐 Web Development</h3>
                <p>Learn HTML, CSS and website design.</p>
                <span>Beginner</span>
                <p>6 weeks</p>
            </article>

            <article class="course-card">
                <h3>🐍 Python Programming</h3>
                <p>Understand programming concepts and logic.</p>
                <span>Beginner</span>
                <p>8 weeks</p>
            </article>

            <article class="course-card">
                <h3>🗄️ Database Design</h3>
                <p>Learn how to store and manage information.</p>
                <span>Advanced</span>
                <p>5 weeks</p>
            </article>

        </div>

        <section id="beginner-courses">

            <h2>Beginner Courses</h2>

            <div class="course-container">

                <article class="course-card">
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS and website design.</p>
                    <span>6 weeks</span>
                </article>

                <article class="course-card">
                    <h3>Python Programming</h3>
                    <p>Understand programming concepts and logic.</p>
                    <span>8 weeks</span>
                </article>

            </div>

        </section>

        <section class="course-summary">

            <h2>Course at a Glance</h2>

            <ul>
                <li>Web Development (6 weeks)</li>
                <li>Python Programming (8 weeks)</li>
                <li>Database Design (5 weeks)</li>
            </ul>

            <p>Total duration: 19 weeks</p>

        </section>

    </section>


    <!-- DATABASE-POWERED RESOURCES -->
    <section id="resources">

        <h2>Study Resources</h2>

        <p>
            Explore learning materials uploaded to Mindspace.
        </p>

        <p>
            <a href="add.php">Add New Resource</a>
        </p>

        <!-- Search and Filter -->
        <form method="get" action="index.php" class="search-form">

            <input
                type="search"
                name="q"
                placeholder="Search resources..."
                value="<?= htmlspecialchars($search) ?>"
            >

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

            <a href="index.php">Reset</a>

        </form>

        <p>
            Total Resources Found:
            <?= $totalResources ?>
        </p>

        <!-- Resource Cards -->
        <div class="resource-grid">

            <?php if (empty($resources)): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($resources as $row): ?>

                <article class="resource-card">

                    <?php if (!empty($row['ResourceImage'])): ?>

                        <img
                            src="uploads/<?= rawurlencode($row['ResourceImage']) ?>"
                            alt="Resource image"
                        >

                    <?php endif; ?>

                    <h3>
                        <?= htmlspecialchars($row['ResourceTitle']) ?>
                    </h3>

                    <p>
                        Type:
                        <?= htmlspecialchars($row['ResourceType']) ?>
                    </p>

                    <?php if (!empty($row['ResourceURL'])): ?>

                        <a
                            href="<?= htmlspecialchars($row['ResourceURL']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Open Resource
                        </a>

                    <?php endif; ?>

                    <p>
                        <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">
                            Edit
                        </a>
                    </p>

                    <form
                        action="delete.php"
                        method="post"
                        onsubmit="return confirm('Are you sure you want to delete this resource?');"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $row['ResourceID'] ?>"
                        >

                        <button type="submit">Delete</button>

                    </form>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- Pagination -->
        <div class="pagination">

            <p>
                Page <?= $page ?> of <?= $totalPages ?>
            </p>

            <?php
            for ($i = 1; $i <= $totalPages; $i++) {

                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);
            ?>

                <a href="<?= htmlspecialchars($url) ?>">
                    <?= $i ?>
                </a>

            <?php } ?>

        </div>

    </section>


    <!-- MEDIA SECTION -->
    <section id="media">

        <h2>Learning Media</h2>

        <h3>Video Lesson</h3>

        <video controls width="100%">
            <source src="Video.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>

        <h3>Audio Lesson</h3>

        <audio controls>
            <source src="media/lesson.mp3" type="audio/mpeg">
            Your browser does not support audio playback.
        </audio>

    </section>

</main>



<!-- SIDEBAR -->
<aside>

    <h2>Latest Announcements</h2>

    <p>Explore new learning materials and resources.</p>

    <h2>Study Tip</h2>

    <p>Stay consistent, practise regularly and keep learning.</p>

</aside>


<!-- FOOTER -->
<footer id="contact">

    <h2>Mindspace</h2>

    <p>Where Curiosity Meets Possibility</p>

    <p>Contact: mindspace@example.com</p>

    <p>
        &copy; <?= date('Y') ?> Mindspace. All rights reserved.
    </p>

</footer>

</body>
</html>
