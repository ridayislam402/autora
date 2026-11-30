<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (isAdminLoggedIn()) {
    header("Location: " . BASE_URL . "/admin/dashboard.php");
    exit;
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $loginError = 'Security verification failed. Please refresh.';
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $loginError = 'Please provide both username and password.';
        } else {
            try {
                $db = getDb();
                $stmt = $db->prepare("SELECT * FROM admins WHERE username = :user LIMIT 1");
                $stmt->execute(['user' => $username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password_hash'])) {
                    // Regenerate session id for session fixation protection
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_user'] = $admin['username'];
                    $_SESSION['admin_name'] = $admin['full_name'];
                    $_SESSION['admin_role'] = $admin['role'];

                    header("Location: " . BASE_URL . "/admin/dashboard.php");
                    exit;
                } else {
                    $loginError = 'Invalid administrator credentials. Access denied.';
                }
            } catch (Exception $e) {
                $loginError = 'Database authentication error. Please check server configuration.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Authentication | AUTORA Atelier</title>
  <meta name="robots" content="noindex, nofollow">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/style.css">

  <style>
    body {
      background: radial-gradient(circle at 50% 30%, #151A24 0%, #090B0F 85%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
    .login-box {
      width: 100%;
      max-width: 440px;
      background: #11151C;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      padding: 2.75rem 2.25rem;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8), 0 0 30px rgba(214, 173, 96, 0.15);
      position: relative;
    }
    .login-box::before {
      content: "";
      position: absolute;
      top: 0;
      left: 10%;
      right: 10%;
      height: 2px;
      background: var(--accent-gold);
    }
  </style>
</head>
<body>

  <div class="login-box">
    <div class="text-center mb-4">
      <div class="brand-emblem mx-auto mb-3" style="width: 50px; height: 50px;">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="#D6AD60" stroke-width="1.6"/>
          <path d="M12 6L6 10V14L12 18L18 14V10L12 6Z" fill="rgba(214, 173, 96, 0.2)" stroke="#F4D590" stroke-width="1.2"/>
        </svg>
      </div>
      <h2 class="font-heading mb-1" style="font-size: 1.5rem; letter-spacing: 0.1em; color: #FFFFFF;">AUTORA</h2>
      <p class="text-gold" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.2em; font-weight: 700;">Showroom Command Center</p>
    </div>

    <?php if (!empty($loginError)): ?>
      <div class="alert alert-danger" style="font-size: 0.85rem; padding: 0.75rem 1rem;">
        <?php echo htmlspecialchars($loginError); ?>
      </div>
    <?php endif; ?>

    <form action="" method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

      <div class="mb-3">
        <label class="form-label" style="font-size: 0.75rem;">Administrator Username</label>
        <input type="text" name="username" class="form-control" required placeholder="admin" value="admin" autocomplete="username">
      </div>

      <div class="mb-4">
        <label class="form-label" style="font-size: 0.75rem;">Security Password</label>
        <input type="password" name="password" class="form-control" required placeholder="••••••••" value="admin123" autocomplete="current-password">
        <div class="d-flex justify-content-between align-items-center mt-2" style="font-size: 0.72rem; color: var(--text-muted);">
          <span>Default Demo: admin / admin123</span>
        </div>
      </div>

      <button type="submit" name="login_submit" class="btn-gold w-100 py-3 mb-3">
        <span>Enter Command Console</span>
      </button>

      <div class="text-center">
        <a href="<?php echo BASE_URL; ?>/index.php" class="text-secondary" style="font-size: 0.8rem; text-decoration: none;">
          &larr; Return to Public Showroom
        </a>
      </div>
    </form>
  </div>

</body>
</html>
