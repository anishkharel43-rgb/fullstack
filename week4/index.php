<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.course_name LIKE :search';
    $params['search'] = '%' . $search . '%';
}

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
if ($filter !== '' && in_array($filter, $allowedLevels, true)) {
    $where[] = 'c.level = :filter';
    $params['filter'] = $filter;
} else {
    $filter = '';
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses c';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.course_name, c.description, c.level, c.duration_weeks, c.image'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$defaultImages = [
    'Data Science' => 'images/data-science.png',
    'Programming Basics' => 'images/programming.png',
    'Web Development' => 'images/web-development.png',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>LearnHub</h1>
    <p>Student Learning Resource Platform</p>
  </header>

  <nav>
    <a href="index.php#courses">Courses</a>
    <a href="add.php">Add Course</a>
    <a href="index.php#tutorials">Tutorials</a>
    <a href="index.php#media">Video and Audio</a>
    <a href="index.php#footer">Contact</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>

  <div class="container">

    <main>
      <section id="courses">
        <h2>Courses</h2>
        <p>Here are some courses available for students.</p>

        <!-- Search and Filter Form -->
        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search courses..."
                 value="<?= htmlspecialchars($search) ?>">

          <select name="filter">
            <option value="">All Levels</option>
            <?php foreach ($allowedLevels as $lvl): ?>
              <option value="<?= htmlspecialchars($lvl) ?>" <?= $filter === $lvl ? 'selected' : '' ?>>
                <?= htmlspecialchars($lvl) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <div class="cards">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
            <?php
            $imageSrc = !empty($row['image'])
                ? 'uploads/' . rawurlencode($row['image'])
                : ($defaultImages[$row['course_name']] ?? null);
            ?>
            <article class="card">
              <?php if ($imageSrc !== null): ?>
                <img class="course-image" src="<?= htmlspecialchars($imageSrc) ?>" alt="<?= htmlspecialchars($row['course_name']) ?> course">
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['course_name']) ?></h3>
              <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
              <span><?= htmlspecialchars($row['level']) ?> - <?= htmlspecialchars(formatDuration($row['duration_weeks'])) ?></span>
              <div class="actions">
                <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- Pagination Links -->
        <div class="pagination">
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
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
          }
          ?>
        </div>
      </section>

      <section id="tutorials">
        <h2>Tutorials</h2>
        <article>
          <h3>Study Steps</h3>
          <ol>
            <li>Read your notes.</li>
            <li>Practice with exercises.</li>
            <li>Revise before the exam.</li>
          </ol>
        </article>
        <article>
          <h3>Useful Links</h3>
          <ul>
            <li><a href="https://developer.mozilla.org/">MDN Web Docs</a></li>
            <li><a href="https://www.w3schools.com/">W3Schools</a></li>
          </ul>
        </article>
      </section>

      <section id="media">
        <h2>Video and Audio</h2>
        <figure>
          <video controls width="400">
            <source src="media/intro.mp4" type="video/mp4">
          </video>
          <figcaption>Introduction video</figcaption>
        </figure>
        <audio controls>
          <source src="media/audio.mpeg" type="audio/mpeg">
        </audio>
      </section>
    </main>

    <aside>
      <h2>Announcements</h2>
      <ul>
        <li>New notes added.</li>
        <li>Workshop starts Monday.</li>
      </ul>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="index.php#tutorials">Tutorials</a></li>
      </ul>
    </aside>

  </div>

  <footer id="footer">
    <section>
      <h3>LearnHub</h3>
      <p>Learning resources for students.</p>
    </section>
    <section>
      <h3>Contact</h3>
      <p>support@learnhub.com</p>
    </section>
    <p class="copy">&copy; 2026 LearnHub</p>
  </footer>

</body>
</html>