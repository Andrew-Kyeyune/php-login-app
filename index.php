<?php
declare(strict_types=1);
session_start();

$msg = $_SESSION['msg'] ?? null;
$msg_type = $_SESSION['msg_type'] ?? null;
unset($_SESSION['msg'], $_SESSION['msg_type']);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <div class="container">
    <div class="left"></div>

    <div class="right">
      <div class="card">
        <h2>Welcome Earthlite Holdings</h2>

        <?php if ($msg): ?>
          <div class="msg <?= htmlspecialchars($msg_type) ?>">
            <?= htmlspecialchars($msg) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="auth/login.php">
          <label>Name</label>
          <input class="input" type="text" name="name" required />

          <label>Password</label>
          <input class="input" type="password" name="password" required />

          <div class="row">
            <label>
              <input type="checkbox" name="remember" value="1" />
              Remember me
            </label>
            <a href="auth/forgot_password.php">Forgot your password?</a>
          </div>

          <button class="btn btn-primary" type="submit">Login</button>
        </form>

        <a href="auth/register.php">
          <button class="btn btn-secondary" type="button">Register if you are a new member</button>
        </a>
      </div>
    </div>
  </div>
</body>
</html>
