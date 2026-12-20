<?php
require 'connect.php';
require 'auth_check.php';
$errors = [];

$title = '';
$courseID = '';
$type = '';
$url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $courseID = trim($_POST['courseID'] ?? '');
    $type = $_POST['type'] ?? '';
    $url = trim($_POST['url'] ?? '');

    // Validate title
    if ($title === '') {
        $errors[] = 'Resource title is required.';
    } elseif (strlen($title) > 100) {
        $errors[] = 'Resource title must not exceed 100 characters.';
    }

    // Validate Course ID
    if (!filter_var($courseID, FILTER_VALIDATE_INT) || $courseID < 1) {
        $errors[] = 'Please enter a valid Course ID.';
    }

    // Validate resource type
    if (!in_array($type, ['PDF', 'Video'], true)) {
        $errors[] = 'Please select a valid resource type.';
    }

    // Validate URL
    if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid resource URL.';
    }

    // Handle image upload
    $imageName = null;

    if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was an error uploading the image.';
        } elseif ($_FILES['file']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 2 MB.';
        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['file']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
            } else {
                $imageName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
            }
        }
    }

    // Insert resource if there are no errors
    if (empty($errors)) {

        if ($imageName !== null) {
            $uploadPath = __DIR__ . '/uploads/' . $imageName;

            if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
                $errors[] = 'Failed to save uploaded image.';
            }
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO Resources
                    (CourseID, ResourceTitle, ResourceType, ResourceURL, ResourceImage)
                    VALUES (?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $courseID,
                    $title,
                    $type,
                    $url !== '' ? $url : null,
                    $imageName
                ]);

                echo "<script>window.location.href = 'resources.php';</script>";
                exit;

            } catch (PDOException $e) {
                if ($imageName !== null && file_exists(__DIR__ . '/uploads/' . $imageName)) {
                    unlink(__DIR__ . '/uploads/' . $imageName);
                }

                $errors[] = 'Unable to add resource.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Resource | Mindspace</title>
</head>
<body>

<h1>Add New Resource</h1>

<?php foreach ($errors as $error): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <label>Resource Title:</label><br>
    <input type="text" name="title"
           value="<?= htmlspecialchars($title) ?>"><br><br>

    <label>Course ID:</label><br>
    <input type="number" name="courseID"
           value="<?= htmlspecialchars($courseID) ?>"><br><br>

    <label>Resource Type:</label><br>
    <select name="type">
        <option value="">Select Type</option>
        <option value="PDF" <?= $type === 'PDF' ? 'selected' : '' ?>>PDF</option>
        <option value="Video" <?= $type === 'Video' ? 'selected' : '' ?>>Video</option>
    </select><br><br>

    <label>Resource URL:</label><br>
    <input type="url" name="url"
           value="<?= htmlspecialchars($url) ?>"><br><br>

    <label>Upload Image (JPG, PNG, WEBP – Max 2MB):</label><br>
    <input type="file" name="file"
           accept=".jpg,.jpeg,.png,.webp"><br><br>

    <button type="submit">Add Resource</button>

</form>

<p><a href="resources.php">Back to Resources</a></p>

</body>
</html>
