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

  <main class="auth-box">
    <h2>Profile Settings</h2>
    
    <?php if ($isEmailUser): ?>
      <div class="tabs" role="tablist" aria-label="Profile settings options">
        <button type="button" class="tab <?= $activeTab === 'username' ? 'active' : '' ?>" role="tab" aria-selected="<?= $activeTab === 'username' ? 'true' : 'false' ?>" aria-controls="username-form" id="username-tab" data-target="username-form">USERNAME</button>
        <button type="button" class="tab <?= $activeTab === 'password' ? 'active' : '' ?>" role="tab" aria-selected="<?= $activeTab === 'password' ? 'true' : 'false' ?>" aria-controls="password-form" id="password-tab" data-target="password-form">PASSWORD</button>
      </div>
    <?php else: ?>
      <div class="oauth-info-box" role="alert">
        <strong>OAuth Account</strong>
        <p>You signed in with <?= ucfirst(htmlspecialchars($currentUser['origin'] ?? 'OAuth')) ?>. Username and password management is handled by your <?= ucfirst(htmlspecialchars($currentUser['origin'] ?? 'OAuth')) ?> account.</p>
      </div>
    <?php endif; ?>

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

    <?php if ($isEmailUser): ?>
    <!-- Username Change Form -->
    <form method="POST" action="" id="username-form" role="tabpanel" aria-labelledby="username-tab" class="<?= $activeTab === 'username' ? 'active' : '' ?>">
      <input type="hidden" name="form_action" value="update_username">
      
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

    <!-- Password Change Form -->
    <form method="POST" action="" id="password-form" role="tabpanel" aria-labelledby="password-tab" class="<?= $activeTab === 'password' ? 'active' : '' ?>">
      <input type="hidden" name="form_action" value="update_password">
      
      <div class="form-group">
        <label for="current-password">Current Password</label>
        <div class="password-field">
          <input type="password" id="current-password" name="current_password" placeholder="Enter current password" aria-label="Current password" required />
          <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="current-password">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
          </button>
        </div>
      </div>
      
      <div class="form-group">
        <label for="new-password">New Password</label>
        <div class="password-field">
          <input type="password" id="new-password" name="new_password" placeholder="Enter new password" aria-label="New password" required />
          <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="new-password">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="repeat-password">Repeat New Password</label>
        <div class="password-field">
          <input type="password" id="repeat-password" name="repeat_password" placeholder="Repeat new password" aria-label="Repeat new password" required />
          <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="repeat-password">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn">Update Password</button>
    </form>
    <?php endif; ?>

    <div class="account-info">
      <h3 class="account-info-title">Account Information</h3>
      <table class="info-table">
        <tbody>
          <tr>
            <th>Username</th>
            <td><?= htmlspecialchars($currentUser['username']) ?></td>
          </tr>
          <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($currentUser['email'] ?? 'N/A') ?></td>
          </tr>
          <tr>
            <th>Login Method</th>
            <td><?= ucfirst(htmlspecialchars($currentUser['origin'] ?? 'email')) ?></td>
          </tr>
          <?php if (isAdmin()): ?>
          <tr>
            <th>Role</th>
            <td class="admin-badge">Administrator</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

<script>
  <?php if ($isEmailUser): ?>
  // Tab switch with ARIA updates
  const tabs = document.querySelectorAll('.tab');
  const forms = document.querySelectorAll('form');
  
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => {
        t.classList.remove('active');
        t.setAttribute('aria-selected', 'false');
      });
      tab.classList.add('active');
      tab.setAttribute('aria-selected', 'true');
      
      forms.forEach(f => f.classList.remove('active'));
      const targetForm = document.getElementById(tab.dataset.target);
      targetForm.classList.add('active');
      
      // Update URL without page reload
      const tabName = tab.dataset.target === 'username-form' ? 'username' : 'password';
      const url = new URL(window.location);
      url.searchParams.set('tab', tabName);
      window.history.pushState({}, '', url);
    });
  });

  // Password visibility toggle with aria-pressed
  document.querySelectorAll('.toggle-eye').forEach(button => {
    button.addEventListener('click', () => {
      const inputId = button.getAttribute('aria-controls');
      const input = document.getElementById(inputId);
      const isPressed = button.getAttribute('aria-pressed') === 'true';
      
      if (isPressed) {
        input.type = 'password';
        button.setAttribute('aria-pressed', 'false');
        button.setAttribute('aria-label', 'Show password');
      } else {
        input.type = 'text';
        button.setAttribute('aria-pressed', 'true');
        button.setAttribute('aria-label', 'Hide password');
      }
    });
  });
  <?php endif; ?>
</script>
</body>
</html>
