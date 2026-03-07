<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login / Register</title>
  <link rel="stylesheet" href="public/styles/auth.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <header>
    <a href="index.php" class="logo"><img src="public/images/logo.png" alt="The Fragrance Hub - Return to home"></a>
  </header>

  <?php $action = $_GET['action'] ?? 'login'; ?>
  <main class="auth-box">
    <h1 class="visually-hidden">Login or Register for The Fragrance Hub</h1>
    <div>
      <div class="tabs" role="tablist" aria-label="Authentication options">
        <button type="button" class="tab <?php echo $action === 'login' ? 'active' : ''; ?>" role="tab" aria-selected="<?php echo $action === 'login' ? 'true' : 'false'; ?>" aria-controls="login" id="login-tab" data-target="login">LOGIN</button>
        <button type="button" class="tab <?php echo $action === 'register' ? 'active' : ''; ?>" role="tab" aria-selected="<?php echo $action === 'register' ? 'true' : 'false'; ?>" aria-controls="register" id="register-tab" data-target="register">REGISTER</button>
      </div> 

      <?php if (!empty($error)): ?>
        <div class="error-message" role="alert" aria-live="assertive" style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="success-message" role="status" aria-live="polite" style="background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>
      <!-- login form -->
      <form method="POST" action="" id="login" role="tabpanel" aria-labelledby="login-tab" class="<?php echo $action === 'login' ? 'active' : ''; ?>">
        <input type="hidden" name="action" value="login">
        <input type="text" name="username" placeholder="Username" aria-label="Username" value="<?= htmlspecialchars($form_data['username'] ?? '') ?>" required style="margin-top: 30px;"/>
        <div class="password-field">
          <input type="password" name="password" placeholder="Password" aria-label="Password" id="login-password" required />
          <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="login-password">
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>
        <div id="login-extra-actions">
          <a href="index.php?action=resetpassword">Forgot password?</a>
          <label class="checkbox">
            <input type="checkbox" name="remember_me" id="remember-me" <?= !empty($form_data['remember_me']) ? 'checked' : '' ?>/> Remember me
          </label>
        </div>
        <?php if (isset($_SESSION['login_tries']) && $_SESSION['login_tries'] >= 3): ?>
            <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($_ENV['RECAPTCHA_SITEKEY']) ?>"></div>
        <?php endif; ?>
        <button class="btn" type="submit" style="margin-top: 30px;">LOGIN</button>
      </form>
      <!-- register form -->
      <form method="POST" action="" id="register" role="tabpanel" aria-labelledby="register-tab" class="<?php echo $action === 'register' ? 'active' : ''; ?>">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Username" aria-label="Username" value="<?= htmlspecialchars($form_data['username'] ?? '') ?>" required />
        <input type="email" name="email" placeholder="Email" aria-label="Email address" value="<?= htmlspecialchars($form_data['email'] ?? '') ?>" required />
        <div class="password-field">
          <input type="password" name="password" placeholder="Password" aria-label="Password" id="register-password" required />
          <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="register-password">
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>
        <div class="password-field">
          <input type="password" name="repeat_password" placeholder="Repeat password" aria-label="Repeat password" id="register-password-repeat" required />
          <button type="button" class="toggle-eye" aria-label="Show password" aria-pressed="false" aria-controls="register-password-repeat">
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>
        <label class="checkbox">
          <input type="checkbox" name="accept_tos" id="tos-checkbox" <?= !empty($form_data['accept_tos']) ? 'checked' : '' ?> required /> Accept Terms of Service
        </label>
        <button class="btn" id="signup-btn" type="submit">SIGN UP</button>
      </form>
    </div>
  </main>
  <div class="oauth-box">
    <p>Or continue with</p>
    <div class="oauth-buttons">
      <a href="https://github.com/login/oauth/authorize?client_id=<?= $_ENV['GITHUB_CLIENT_ID'] ?>&scope=read:user" class="oauth-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-github" viewBox="0 0 16 16">
          <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8"/>
        </svg>
        Sign in with GitHub
      </a>
      <a href="index.php?action=oauth&provider=reddit" class="oauth-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FF4500" viewBox="0 0 16 16">
          <path d="M6.167 8a.83.83 0 0 0-.83.83c0 .459.372.84.83.831a.831.831 0 0 0 0-1.661m1.843 3.647c.315 0 1.403-.038 1.976-.611a.23.23 0 0 0 0-.306.213.213 0 0 0-.306 0c-.353.363-1.126.487-1.67.487-.545 0-1.308-.124-1.671-.487a.213.213 0 0 0-.306 0 .213.213 0 0 0 0 .306c.564.563 1.652.61 1.977.61m.992-2.807c0 .458.373.83.831.83s.83-.381.83-.83a.831.831 0 0 0-1.66 0z"/>
          <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.828-1.165c-.315 0-.602.124-.812.325-.801-.573-1.9-.945-3.121-.993l.534-2.501 1.738.372a.83.83 0 1 0 .83-.869.83.83 0 0 0-.744.468l-1.938-.41a.2.2 0 0 0-.153.028.2.2 0 0 0-.086.134l-.592 2.788c-1.24.038-2.358.41-3.17.992-.21-.2-.496-.324-.81-.324a1.163 1.163 0 0 0-.478 2.224q-.03.17-.029.353c0 1.795 2.091 3.256 4.669 3.256s4.668-1.451 4.668-3.256c0-.114-.01-.238-.029-.353.401-.181.688-.592.688-1.069 0-.65-.525-1.165-1.165-1.165"/>
        </svg>
        Sign in with Reddit
      </a>
    </div>
  </div>
<script>
  // tab switch with ARIA updates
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
      
      const action = tab.dataset.target;
      const url = new URL(window.location);
      url.searchParams.set('action', action);
      window.history.pushState({}, '', url);
    });
  });

  // password visibility toggle with aria-pressed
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

  // Enable/disable signup button based on ToS checkbox
  const tosCheckbox = document.getElementById('tos-checkbox');
  const signupBtn = document.getElementById('signup-btn');
  
  tosCheckbox.addEventListener('change', () => {
    signupBtn.disabled = !tosCheckbox.checked;
  });

  tosCheckbox.addEventListener('change', () => {
    signupBtn.disabled = !tosCheckbox.checked;
  });
</script>
</body>
</html>
