<?php
require_once 'auth.php';
require_once 'db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';
$mode = $_GET['mode'] ?? 'login'; // 'login' or 'register'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();

    if (isset($_POST['register'])) {
        $username = trim($_POST['username']);
        $email    = trim($_POST['email']);
        $password = $_POST['password'];

        if (strlen($username) < 3) {
            $error = 'Username must be at least 3 characters.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            $stmt = $db->prepare("SELECT id FROM users WHERE username=? OR email=?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = 'Username or email already taken.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (?,?,?)");
                $stmt->execute([$username, $email, $hash]);
                $success = 'Account created! You can now log in.';
                $mode = 'login';
            }
        }
    } elseif (isset($_POST['login'])) {
        $identifier = trim($_POST['identifier']);
        $password   = $_POST['password'];

        $stmt = $db->prepare("SELECT * FROM users WHERE username=? OR email=?");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username/email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FocusFlow — <?= $mode === 'login' ? 'Sign In' : 'Create Account' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #0d0d0f;
    --surface: #16161a;
    --border: #2a2a30;
    --accent: #c8f74a;
    --accent-dim: rgba(200,247,74,0.12);
    --text: #e8e8f0;
    --muted: #6b6b80;
    --danger: #ff5f5f;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  /* Animated background blobs */
  .bg-blobs {
    position: fixed; inset: 0; z-index: 0; overflow: hidden;
    pointer-events: none;
  }
  .blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.18;
    animation: drift 12s ease-in-out infinite alternate;
  }
  .blob-1 { width: 500px; height: 500px; background: #c8f74a; top: -100px; right: -100px; }
  .blob-2 { width: 400px; height: 400px; background: #4a8cf7; bottom: -100px; left: -80px; animation-delay: 4s; }
  .blob-3 { width: 300px; height: 300px; background: #f74ac8; top: 40%; left: 40%; animation-delay: 8s; }

  @keyframes drift {
    from { transform: translate(0, 0) scale(1); }
    to   { transform: translate(30px, 20px) scale(1.08); }
  }

  .page {
    position: relative; z-index: 1;
    width: 100%; max-width: 440px;
    padding: 16px;
  }

  .logo {
    text-align: center;
    margin-bottom: 36px;
  }
  .logo h1 {
    font-family: 'Syne', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: -0.04em;
    color: var(--text);
  }
  .logo h1 span { color: var(--accent); }
  .logo p { color: var(--muted); font-size: 0.88rem; margin-top: 4px; }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 36px;
    animation: slideUp 0.5s ease;
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .tabs {
    display: flex;
    background: var(--bg);
    border-radius: 10px;
    padding: 4px;
    margin-bottom: 28px;
  }
  .tab {
    flex: 1;
    padding: 9px;
    text-align: center;
    font-family: 'Syne', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    border-radius: 7px;
    text-decoration: none;
    transition: all 0.2s;
  }
  .tab.active {
    background: var(--accent);
    color: #0d0d0f;
  }

  .form-group { margin-bottom: 16px; }
  label {
    display: block;
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--muted);
    margin-bottom: 7px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  input {
    width: 100%;
    padding: 12px 16px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    transition: border-color 0.2s;
    outline: none;
  }
  input:focus { border-color: var(--accent); }

  .btn {
    width: 100%;
    padding: 13px;
    background: var(--accent);
    color: #0d0d0f;
    border: none;
    border-radius: 10px;
    font-family: 'Syne', sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    margin-top: 8px;
    transition: opacity 0.2s, transform 0.1s;
    letter-spacing: 0.02em;
  }
  .btn:hover { opacity: 0.88; }
  .btn:active { transform: scale(0.98); }

  .alert {
    padding: 11px 14px;
    border-radius: 9px;
    font-size: 0.88rem;
    margin-bottom: 18px;
  }
  .alert-error   { background: rgba(255,95,95,0.1); border: 1px solid rgba(255,95,95,0.3); color: var(--danger); }
  .alert-success { background: var(--accent-dim); border: 1px solid rgba(200,247,74,0.3); color: var(--accent); }
</style>
</head>
<body>

<div class="bg-blobs">
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>
</div>

<div class="page">
  <div class="logo">
    <h1>Focus<span>Flow</span></h1>
    <p>Your simple productivity companion</p>
  </div>

  <div class="card">
    <div class="tabs">
      <a href="?mode=login"    class="tab <?= $mode==='login'    ? 'active' : '' ?>">Sign In</a>
      <a href="?mode=register" class="tab <?= $mode==='register' ? 'active' : '' ?>">Register</a>
    </div>

    <?php if ($error):   ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <?php if ($mode === 'login'): ?>
    <form method="POST">
      <div class="form-group">
        <label>Username or Email</label>
        <input type="text" name="identifier" placeholder="you@example.com" required autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" name="login" class="btn">Sign In →</button>
    </form>

    <?php else: ?>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="cooluser" required autofocus>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="you@example.com" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="min 6 characters" required>
      </div>
      <button type="submit" name="register" class="btn">Create Account →</button>
    </form>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
