<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>The Fragrance Hub - Profile</title>
  <link rel="stylesheet" href="public/styles/profile.css" />
</head>
<body>
  <!-- Header -->
  <header class="header" role="banner">
    <h1 class="visually-hidden">User Profile</h1>
    <a href="index.php" class="logo"><img src="public/images/logo.png" alt="The Fragrance Hub Logo"></a>
    
    <div id="icons-container">
      <a href="../../index.php?action=charts" title="Browse Fragrances">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
      </a>
      <a href="../../index.php?action=logout" title="Logout">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
        </svg>
      </a>
    </div>
  </header>

  <main class="auth-box">
    <h2>Profile Settings</h2>
    
    <?php if (!empty($error)): ?>
      <div class="error-message" role="alert" aria-live="assertive">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="success-message" role="status" aria-live="polite">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="current-username">Current Username</label>
        <input type="text" id="current-username" value="<?= htmlspecialchars($currentUser['username']) ?>" disabled />
      </div>
      
      <div class="form-group">
        <label for="username">New Username</label>
        <input type="text" id="username" name="username" placeholder="Enter new username" aria-label="New username" required />
      </div>

      <button type="submit" class="btn">Update Username</button>
    </form>

    <div class="account-info">
      <p class="account-info-title">Account Information</p>
      <p><strong>Email:</strong> <?= htmlspecialchars($currentUser['email']) ?></p>
      <?php if (isAdmin()): ?>
        <p class="admin-badge"><strong>Role:</strong> Administrator</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
