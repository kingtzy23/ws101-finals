<?php
require 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $user_type = ($_POST['user_type'] === 'admin') ? 'admin' : 'faculty';

    if (!$fullname) $errors[] = 'Fullname required.';
    if (!$email) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be 6+ chars.';
    if ($password !== $password2) $errors[] = 'Passwords do not match.';

    // handle picture upload
    $picturePath = null;
    if (!empty($_FILES['picture']['name'])) {
        $ext = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            $errors[] = 'Invalid picture format.';
        } else {
            $newName = uniqid('p_', true) . '.' . $ext;
            $uploadDir = __DIR__ . '/uploads/';
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $dst = $uploadDir . $newName;
            if (!move_uploaded_file($_FILES['picture']['tmp_name'], $dst)) {
                $errors[] = 'Failed to upload picture.';
            } else {
                $picturePath = 'uploads/' . $newName;
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'Email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (fullname,email,password,user_type,picture) VALUES (?,?,?,?,?)');
            $stmt->execute([$fullname, $email, $hash, $user_type, $picturePath]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register</title>

<style>
    * { box-sizing: border-box; font-family: Poppins, sans-serif; }

    body {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        margin: 0;
    }

    .container {
        width: 100%;
        max-width: 430px;
    }

    .card {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        animation: fadeIn .4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        margin-bottom: 5px;
        color: #333;
    }

    .subtitle {
        text-align: center;
        color: #555;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .form-row {
        margin-bottom: 15px;
    }

    label {
        font-size: 14px;
        color: #444;
    }

    input, select {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus, select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 4px rgba(78,115,223,0.35);
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #4e73df;
        border: none;
        border-radius: 10px;
        color: #fff;
        font-size: 15px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    button:hover {
        background: #3b5fc2;
    }

    .small {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    a {
        color: #1cc88a;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .error-box {
        background: #ffe5e5;
        padding: 10px;
        border-radius: 8px;
        color: #b30000;
        margin-bottom: 12px;
        font-size: 14px;
    }
</style>

</head>

<body>

<div class="container">
  <form method="post" enctype="multipart/form-data" class="card">
    <h2>Create Account</h2>
    <div class="subtitle">Fill out the form to register</div>

    <?php if(!empty($errors)): ?>
    <div class="error-box">
      <?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?>
    </div>
    <?php endif; ?>

    <div class="form-row">
        <label>Fullname</label>
        <input name="fullname" required>
    </div>

    <div class="form-row">
        <label>Email</label>
        <input name="email" type="email" required>
    </div>

    <div class="form-row">
        <label>Password</label>
        <input name="password" type="password" required>
    </div>

    <div class="form-row">
        <label>Confirm Password</label>
        <input name="password2" type="password" required>
    </div>

    <div class="form-row">
        <label>User Type</label>
        <select name="user_type">
            <option value="faculty">Faculty</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <div class="form-row">
        <label>Picture (optional)</label>
        <input name="picture" type="file" accept="image/*">
    </div>

    <button type="submit">Register</button>

    <p class="small">Already registered? <a href="login.php">Login</a></p>
  </form>
</div>

</body>
</html>
