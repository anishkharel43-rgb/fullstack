<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'SELECT id AS user_id, username, password FROM users WHERE username = :username'
            );
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['username'] = $user['username'];

                header('Location: index.php');
                exit;
            }

            $error = 'Invalid username or password.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Login could not be completed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>LearnHub</h1>
    <p>Student Learning Resource Platform</p>
  </header>

  <nav>
    <a href="index.php">Courses</a>
    <a href="register.php">Register</a>
  </nav>

  <div class="container">
    <main>
      <section>
        <h2>Login</h2>

        <?php if ($error !== ''): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
          <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= htmlspecialchars($username) ?>" required>
          </div>
          <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
          </div>
          <button type="submit">Login</button>
          <a href="register.php">Create an account</a>
        </form>
      </section>
    </main>
  </div>

  <footer id="footer">
    <p class="copy">&copy; 2026 LearnHub</p>
  </footer>
</body>
</html>
