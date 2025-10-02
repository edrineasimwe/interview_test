<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}
$stmt = $pdo->query("SELECT username, email, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --page-bg: #f5fbf8;
      /* very light mint */
      --navbar-start: #9feadf;
      /* mint */
      --navbar-end: #ffd8c2;
      /* soft peach */
      --brand-color: #2b8f74;
      /* teal */
      --accent: #ff8a65;
      /* warm coral for buttons */
      --muted: #6c757d;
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

    .navbar-welcome .greeting {
      color: rgba(36, 49, 66, 0.9);
      margin-right: 12px;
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

    .table thead th {
      background: transparent;
      color: #2b2b2b;
    }

    @media (prefers-color-scheme: dark) {

      /* keep it light and welcoming even in dark mode */
      body {
        background: #0f1720;
        color: #187c95ff;
      }

      .card-welcome {
        background: rgba(16, 22, 28, 0.6);
      }
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-md navbar-welcome shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">MiniAuth</a>
      <div class="d-flex align-items-center">
        <span class="greeting">Hello, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a class="btn btn-sm btn-accent" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>
  <div class="container py-4">
    <div class="card p-4 shadow-sm card-welcome">
      <h4 class="mb-3">Users</h4>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-light">
            <tr>
              <th>Username</th>
              <th>Email</th>
              <th>Signup Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>

</html>