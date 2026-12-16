<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_name, description, level, duration_weeks, image
     FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['course_name'];
$description = $record['description'];
$level = $record['level'];
$lengthWeeks = $record['duration_weeks'];
$errors = [];
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $lengthRaw = trim($_POST['length_weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    $lengthWeeks = filter_var($lengthRaw, FILTER_VALIDATE_INT);
    if ($lengthWeeks === false || $lengthWeeks < 1 || $lengthWeeks > 104) {
        $errors[] = 'Duration must be a whole number of weeks (at least 1).';
    }

    // Image upload validation
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowedMimes[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET course_name = :title,
                     description = :description,
                     level = :level,
                     duration_weeks = :length_weeks,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'length_weeks' => $lengthWeeks,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Course - LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>LearnHub</h1>
    <p>Student Learning Resource Platform</p>
  </header>

  <nav>
    <a href="index.php">Courses</a>
    <a href="add.php">Add Course</a>
  </nav>

  <div class="container">
    <main>
      <section>
        <h2>Edit Course</h2>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <div>
            <label for="title">Course Title</label>
            <input type="text" id="title" name="title" maxlength="150"
                   value="<?= htmlspecialchars($title) ?>">
          </div>

          <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
          </div>

          <div>
            <label for="level">Level</label>
            <select id="level" name="level">
              <?php foreach ($allowedLevels as $lvl): ?>
                <option value="<?= htmlspecialchars($lvl) ?>" <?= $level === $lvl ? 'selected' : '' ?>>
                  <?= htmlspecialchars($lvl) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label for="length_weeks">Duration (in weeks)</label>
            <input type="number" id="length_weeks" name="length_weeks" min="1"
                   value="<?= htmlspecialchars((string) $lengthWeeks) ?>">
          </div>

          <?php if (!empty($record['image'])): ?>
            <div>
              <p>Current Image:</p>
              <img src="uploads/<?= rawurlencode($record['image']) ?>" alt="" width="150">
            </div>
          <?php endif; ?>

          <div>
            <label for="file">Replace Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">
          </div>

          <button type="submit">Save changes</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>

  <footer id="footer">
    <p class="copy">&copy; 2026 LearnHub</p>
  </footer>

</body>
</html>