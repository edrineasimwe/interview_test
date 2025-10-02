<?php
require 'config.php';
$alert = null;
if (isset($_GET['registered'])) {
  $alert = ['type' => 'success', 'text' => 'Registration successful. Please login.'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  if (empty($username) || empty($password)) {
    $alert = ['type' => 'danger', 'text' => 'Enter both username and password.'];
  } else {
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $username;
      header("Location: dashboard.php");
      exit;
    } else {
      $alert = ['type' => 'danger', 'text' => 'Invalid credentials.'];
    }
  }
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Login</title>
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
      <a href="signup.php" class="btn btn-sm btn-accent">Signup</a>
    </div>
  </nav>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4 card-welcome">
          <div class="card-body p-4">
            <h3 class="mb-3 text-center">Login</h3>

            <form method="post" onsubmit="return validateLogin();">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input id="username" name="username" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" required>
              </div>
              <div id="clientAlert"></div>
              <button class="btn btn-accent w-100" type="submit">Login</button>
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
    function validateLogin() {
      document.getElementById('clientAlert').innerHTML = '';
      const u = document.getElementById('username').value.trim();
      const p = document.getElementById('password').value;
      if (!u || !p) { showClientAlert('Enter username and password.'); return false; }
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