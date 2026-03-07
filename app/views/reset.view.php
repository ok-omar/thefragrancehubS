<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password</title>
  <link rel="stylesheet" href="public/styles/reset.css">
</head>
<body>
  <header>
    <a href="index.php" class="logo"><img src="public/images/logo.png" alt="The Fragrance Hub - Return to home"></a>
  </header>

  <main class="reset-box">
    <h1 class="visually-hidden">Reset your password</h1>

    <?php if (!empty($success)): ?>
      <div class="success-message" role="status" aria-live="polite">
        <?php echo htmlspecialchars($success); ?>
      </div>
      <a class="back-link" href="index.php?action=login">Back to login</a>

    <?php else: ?>
      <?php if (!empty($error)): ?>
        <div class="error-message" role="alert" aria-live="assertive">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if ($show_new_password_form): ?>
        <h2>Set a new password</h2>
        <form method="POST" action="" class="active">
          <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
          <div class="password-field">
            <input type="password" name="password" placeholder="New password" aria-label="New password" id="new-password" required />
            <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="new-password">
              <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>
          <div class="password-field">
            <input type="password" name="repeat_password" placeholder="Repeat new password" aria-label="Repeat new password" id="repeat-password" required />
            <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="repeat-password">
              <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
            </button>
          </div>
          <button class="btn" type="submit">SET NEW PASSWORD</button>
        </form>

      <?php else: ?>
        <h2>Forgot your password?</h2>
        <p class="reset-hint">Enter the email address associated with your account and we&rsquo;ll send you a link to reset your password.</p>
        <form method="POST" action="" class="active">
          <input
            type="email"
            name="email"
            placeholder="Email address"
            aria-label="Email address"
            value="<?= htmlspecialchars($email ?? '') ?>"
            required
          />
          <button class="btn" type="submit">SEND RESET LINK</button>
        </form>
        <a class="back-link" href="index.php?action=login">Back to login</a>
      <?php endif; ?>

    <?php endif; ?>
  </main>

  <script>
    document.querySelectorAll('.toggle-eye').forEach(button => {
      button.addEventListener('click', () => {
        const inputId = button.getAttribute('aria-controls');
        const input = document.getElementById(inputId);
        const isPressed = button.getAttribute('aria-pressed') === 'true';
        const eyeOpen = button.querySelector('.eye-open');
        const eyeClosed = button.querySelector('.eye-closed');

        if (isPressed) {
          input.type = 'password';
          button.setAttribute('aria-pressed', 'false');
          button.setAttribute('aria-label', 'Show password');
          eyeOpen.style.display = 'block';
          eyeClosed.style.display = 'none';
        } else {
          input.type = 'text';
          button.setAttribute('aria-pressed', 'true');
          button.setAttribute('aria-label', 'Hide password');
          eyeOpen.style.display = 'none';
          eyeClosed.style.display = 'block';
        }
      });
    });
  </script>
</body>
</html>