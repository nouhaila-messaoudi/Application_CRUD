<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>SkyPortal - Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    /* Same CSS for consistency */
    :root { --primary: #00d2ff; --dark-bg: #0f172a; --glass: rgba(255, 255, 255, 0.03); }
    body {
      min-height: 100vh; display: flex; align-items: center;
      background: radial-gradient(circle at bottom left, rgba(0, 210, 255, 0.1), transparent), var(--dark-bg);
      color: #fff; font-family: 'Inter', sans-serif;
    }
    .auth-card {
      background: var(--glass); backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 28px; padding: 40px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
    }
    .brand-logo { font-size: 2.2rem; font-weight: 800; background: linear-gradient(to right, #00d2ff, #3a7bd5); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; }
    .form-control { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #fff; border-radius: 12px; padding: 12px 15px; }
    .form-control:focus { background: rgba(255, 255, 255, 0.08); border-color: var(--primary); box-shadow: 0 0 15px rgba(0, 210, 255, 0.3); color: #fff; }
    
    .password-wrapper { position: relative; }
    .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--primary); opacity: 0.7; }

    .btn-submit { 
      background: linear-gradient(135deg, #00d2ff, #3a7bd5); border: none; 
      border-radius: 12px; padding: 14px; font-weight: 700; color: #fff;
    }
    .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 210, 255, 0.4); }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="auth-card">
          <div class="brand-logo mb-2">SKYPORTAL</div>
          <p class="text-center text-secondary small mb-5">Create your account to get started</p>
          <form action="register_traitement.php" method="POST">
            <div class="mb-4">
              <label class="form-label small fw-bold text-secondary">EMAIL ADDRESS</label>
              <input type="email" name="email" class="form-control" placeholder="new@skyportal.com" required>
            </div>
            <div class="mb-4">
              <label class="form-label small fw-bold text-secondary">PASSWORD</label>
              <div class="password-wrapper">
                <input type="password" name="password" id="regPassword" class="form-control" placeholder="••••••••" required>
                <i class="bi bi-eye-slash toggle-password" id="toggleRegIcon"></i>
              </div>
            </div>
            <button type="submit" class="btn btn-submit w-100 mb-4">CREATE ACCOUNT</button>
            <p class="text-center small text-secondary">
              Already have an account? <a href="login.php" class="text-info text-decoration-none fw-bold">Login</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    const toggleRegIcon = document.querySelector('#toggleRegIcon');
    const regPassword = document.querySelector('#regPassword');

    toggleRegIcon.addEventListener('click', function () {
      const type = regPassword.getAttribute('type') === 'password' ? 'text' : 'password';
      regPassword.setAttribute('type', type);
      this.classList.toggle('bi-eye');
      this.classList.toggle('bi-eye-slash');
    });
  </script>
</body>
</html>