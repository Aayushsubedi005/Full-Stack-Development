<?php
require 'auth_check.php';
require 'connect.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid Resource ID.');
}

$stmt = $pdo->prepare('SELECT * FROM Resources WHERE ResourceID = ?');
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$title = $resource['ResourceTitle'];
$courseID = $resource['CourseID'];
$type = $resource['ResourceType'];
$url = $resource['ResourceURL'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $courseID = trim($_POST['courseID'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $url = trim($_POST['url'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $error = 'Enter a title of up to 100 characters.';
    } elseif (!filter_var($courseID, FILTER_VALIDATE_INT) || $courseID < 1) {
        $error = 'Enter a valid Course ID.';
    } elseif (!in_array($type, ['PDF', 'Video'], true)) {
        $error = 'Select PDF or Video.';
    } elseif ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $error = 'Enter a valid URL.';
    } elseif (
        isset($_FILES['file']) &&
        $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE &&
        $_FILES['file']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = 'There was a problem uploading the image.';
    }

    $imageName = $resource['ResourceImage'];
    $newImagePath = null;

    if ($error === '' && isset($_FILES['file']) &&
        $_FILES['file']['error'] === UPLOAD_ERR_OK) {

        $file = $_FILES['file'];

        if ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Image must be smaller than 2MB.';
        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $error = 'Only JPG, PNG and WEBP images are allowed.';
            } else {

                $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
                $newImagePath = __DIR__ . '/uploads/' . $imageName;

                if (!move_uploaded_file($file['tmp_name'], $newImagePath)) {
                    $error = 'Unable to save the uploaded image.';
                }
            }
        }
    }

    if ($error === '') {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Resources
                 SET CourseID = ?, ResourceTitle = ?, ResourceType = ?,
                     ResourceURL = ?, ResourceImage = ?
                 WHERE ResourceID = ?'
            );

            $stmt->execute([
                $courseID,
                $title,
                $type,
                $url,
                $imageName,
                $id
            ]);

            // Delete the old image only after successful database update
            if ($newImagePath !== null && !empty($resource['ResourceImage'])) {

                $oldImagePath = __DIR__ . '/uploads/' .
                    basename($resource['ResourceImage']);

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            header('Location: resources.php');
            exit;

        } catch (PDOException $e) {

            // Remove newly uploaded image if database update fails
            if ($newImagePath !== null && is_file($newImagePath)) {
                unlink($newImagePath);
            }

            $error = 'Unable to update the resource.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource | Mindspace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>MINDSPACE</h1>
    <p>Where Curiosity Meets Possibility</p>
</header>

<nav>
    <a href="index.php#home">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="index.php#resources">Resources</a>
    <a href="add.php">Add Resource</a>
    <a href="resources.php">Manage Resources</a>
</nav>

<main>

    <section>

        <h2>Edit Resource</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <p>
                Resource Title:
                <input type="text" name="title"
                    value="<?= htmlspecialchars($title) ?>"
                    maxlength="100" required>
            </p>

            <p>
                Course ID:
                <input type="number" name="courseID"
                    value="<?= htmlspecialchars((string)$courseID) ?>"
                    min="1" required>
            </p>

            <p>
                Resource Type:
                <select name="type" required>
                    <option value="PDF" <?= $type === 'PDF' ? 'selected' : '' ?>>PDF</option>
                    <option value="Video" <?= $type === 'Video' ? 'selected' : '' ?>>Video</option>
                </select>
            </p>

            <p>
                Resource URL:
                <input type="url" name="url"
                    value="<?= htmlspecialchars($url ?? '') ?>">
            </p>

            <?php if (!empty($resource['ResourceImage'])): ?>
                <p>Current Image:</p>
                <img
                    src="uploads/<?= rawurlencode(basename($resource['ResourceImage'])) ?>"
                    width="150"
                    alt="Current Resource Image">
            <?php endif; ?>

            <p>
                Replace Image:
                <input type="file" name="file"
                    accept=".jpg,.jpeg,.png,.webp">
            </p>

            <button type="submit">Update Resource</button>

        </form>

        <p><a href="resources.php">Back to Resources</a></p>

    </section>

</main>

<footer>
    <p>&copy; <?= date('Y') ?> Mindspace. All rights reserved.</p>
</footer>

</body>
</html>
