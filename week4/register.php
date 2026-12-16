<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$username = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '' || mb_strlen($username) > 50) {
        $errors[] = 'Username is required and must be 50 characters or fewer.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if (!hash_equals($password, $confirmPassword)) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        try {
            $check = $pdo->prepare('SELECT 1 FROM users WHERE username = :username');
            $check->execute(['username' => $username]);

            if ($check->fetch()) {
                $errors[] = 'That username is already taken.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare(
                    'INSERT INTO users (username, password) VALUES (:username, :password)'
                );
                $insert->execute([
                    'username' => $username,
                    'password' => $passwordHash,
                ]);

                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $pdo->lastInsertId();
                $_SESSION['username'] = $username;

                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'The account could not be created. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>LearnHub</h1>
    <p>Student Learning Resource Platform</p>
  </header>

  <nav>
    <a href="index.php">Courses</a>
    <a href="login.php">Login</a>
  </nav>

  <div class="container">
    <main>
      <section>
        <h2>Create Account</h2>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post">
          <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50"
                   value="<?= htmlspecialchars($username) ?>" required>
          </div>
          <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" required>
          </div>
          <div>
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
          </div>
          <button type="submit">Register</button>
          <a href="login.php">Already have an account?</a>
        </form>
      </section>
    </main>
  </div>

  <footer id="footer">
    <p class="copy">&copy; 2026 LearnHub</p>
  </footer>
</body>
</html>
