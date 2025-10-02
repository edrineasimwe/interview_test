<?php
require 'config.php';
$alert = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';

  if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
    $alert = ['type' => 'danger', 'text' => 'All fields are required.'];
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $alert = ['type' => 'danger', 'text' => 'Invalid email address.'];
  } elseif (strlen($password) < 6) {
    $alert = ['type' => 'danger', 'text' => 'Password must be at least 6 characters.'];
  } elseif ($password !== $confirm) {
    $alert = ['type' => 'danger', 'text' => 'Passwords do not match.'];
  } else {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
      $alert = ['type' => 'danger', 'text' => 'Username already exists.'];
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $ins = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
      if ($ins->execute([$username, $email, $hash])) {
        header("Location: login.php?registered=1");
        exit;
      } else {
        $alert = ['type' => 'danger', 'text' => 'Registration failed.'];
      }
    }
  }
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Signup</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --page-bg: #f5fbf8;
      --navbar-start: #9feadf;
      --navbar-end: #ffd8c2;
      --brand-color: #2b8f74;
      --accent: #ff8a65;
      --card-bg: rgba(255, 255, 255, 0.95);
    }

    body {
      background: var(--page-bg);
      color: #243142;
    }

    .navbar-welcome {
      background: linear-gradient(90deg, var(--navbar-start), var(--navbar-end));
    }

    .navbar-welcome .navbar-brand {
      color: var(--brand-color);
      font-weight: 700;
    }

    .btn-accent {
      background: var(--accent);
      color: #fff;
      border: none;
    }

    .card-welcome {
      background: var(--card-bg);
      border: none;
      border-radius: 12px;
    }

    @media (prefers-color-scheme: dark) {
      body {
        background: #0f1720;
        color: #e6eef0;
      }

      .card-welcome {
        background: rgba(16, 22, 28, 0.6);
      }
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-welcome shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">MiniAuth</a>
      <a href="login.php" class="btn btn-sm btn-accent">Login</a>
    </div>
  </nav>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-4 card-welcome">
          <div class="card-body p-4">
            <h3 class="mb-3 text-center">Signup</h3>

            <form method="post" onsubmit="return validateSignup();">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input id="username" name="username" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input id="email" name="email" type="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" required minlength="6">
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input id="confirm_password" name="confirm_password" type="password" class="form-control" required
                  minlength="6">
              </div>
              <div id="clientAlert"></div>
              <button class="btn btn-accent w-100" type="submit">Sign up</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    function showClientAlert(msg) {
      const div = document.getElementById('clientAlert');
      div.innerHTML = '<div class="alert alert-danger mt-2" role="alert">' + msg + '</div>';
    }
    function validateSignup() {
      document.getElementById('clientAlert').innerHTML = '';
      const p = document.getElementById('password').value;
      const c = document.getElementById('confirm_password').value;
      if (p.length < 6) { showClientAlert('Password must be at least 6 characters.'); return false; }
      if (p !== c) { showClientAlert('Passwords do not match.'); return false; }
      return true;
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var toastElList = [].slice.call(document.querySelectorAll('.toast'))
      toastElList.map(function (toastEl) {
        var option = { delay: 4000 }
        new bootstrap.Toast(toastEl, option).show()
      })
    });
  </script>

</body>

</html>