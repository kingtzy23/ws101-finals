<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['user_picture'] = $user['picture'];
        header('Location: profile.php');
        exit;
    } else {
        $err = 'Invalid email or password.';
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>

<!-- BEAUTIFUL UPGRADED UI CSS -->
<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-card {
        width: 360px;
        background: rgba(255, 255, 255, 0.96);
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 10px 28px rgba(0,0,0,0.25);
        animation: fadeIn .5s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #1e3a8a;
        font-size: 26px;
    }

    .msg {
        padding: 10px;
        font-size: 14px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    .success {
        background: #e7fbe9;
        color: #197b2c;
    }

    .error {
        background: #ffe1e1;
        color: #b91c1c;
    }

    .form-row {
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }

    .form-row label {
        font-size: 14px;
        margin-bottom: 5px;
        color: #1f2937;
        font-weight: 600;
    }

    .form-row input {
        padding: 10px;
        font-size: 15px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        transition: 0.2s;
    }

    .form-row input:focus {
        border-color: #1e3a8a;
        box-shadow: 0 0 5px rgba(30,58,138,0.3);
    }

    button {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        background: #1e3a8a;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.25s;
    }

    button:hover {
        background: #1e40af;
        transform: scale(1.03);
    }

    .small-text {
        text-align: center;
        margin-top: 12px;
        font-size: 14px;
    }

    .small-text a {
        color: #1e3a8a;
        text-decoration: none;
        font-weight: 600;
    }

    .small-text a:hover {
        text-decoration: underline;
    }
</style>
</head>

<body>
<div class="login-card">

  <h2>Welcome Back</h2>

  <?php if(isset($_GET['registered'])): ?>
    <div class="msg success">Registration successful. Please login.</div>
  <?php endif; ?>

  <?php if($err): ?>
    <div class="msg error"><?= htmlspecialchars($err); ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-row">
      <label>Email</label>
      <input name="email" type="email" required>
    </div>

    <div class="form-row">
      <label>Password</label>
      <input name="password" type="password" required>
    </div>

    <button type="submit">Login</button>
  </form>

  <div class="small-text">
    No account? <a href="register.php">Register</a>
  </div>

</div>
</body>
</html>
