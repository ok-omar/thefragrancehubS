<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="public/styles/admin.css">
  <title>The Fragrance Hub - Admin Panel</title>
</head>
<body>
  <!-- Header -->
  <header class="header" role="banner">
    <h1 class="visually-hidden">Admin Panel - User Management</h1>
    <a href="index.php" class="logo"><img src="public/images/logo.png" alt="The Fragrance Hub Logo"></a>
    
    <div id="icons-container">
      <a href="index.php?action=charts" title="Browse Fragrances">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
      </a>
      <a href="index.php?action=logout" title="Logout">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
        </svg>
      </a>
    </div>
  </header>

  <main class="admin-container">
    <div class="admin-header">
      <h2>User Management</h2>
      <p class="user-count">Total Users: <?= count($users) ?></p>
    </div>

    <div class="table-container">
      <table class="users-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Admin</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= htmlspecialchars($user['id']) ?></td>
              <td><?= htmlspecialchars($user['username']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td>
                <?php if ($user['isAdmin']): ?>
                  <span class="badge badge-admin">Admin</span>
                <?php else: ?>
                  <span class="badge badge-user">User</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ((int)$user['id'] === (int)$_SESSION['user_id']): ?>
                  <span class="current-user-label">Current User</span>
                <?php else: ?>
                  <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete user: <?= htmlspecialchars($user['username']) ?>?');">
                    <input type="hidden" name="delete_user_id" value="<?= htmlspecialchars($user['id']) ?>">
                    <button type="submit" class="delete-btn" title="Delete User">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                      </svg>
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
