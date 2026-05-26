<?php
session_start();
include '../config/db.php';

// ✅ Agar user already logged in hai, toh use home page bhej do
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill all fields";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // ✅ Login Success
            $_SESSION['user'] = $user;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid Email or Password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - BLUVIBE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-box { width: 400px; background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .brand { text-align: center; font-size: 35px; font-weight: bold; margin-bottom: 30px; }
        .brand span { color: #ff4d6d; }
        .btn-login { background: linear-gradient(to right, #ff416c, #ff4b2b); border: none; color: #fff; padding: 12px; border-radius: 10px; width: 100%; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="brand">BLU<span>VIBE</span></div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
        </div>
        <button name="login" class="btn-login">Login</button>
    </form>
    <div class="text-center mt-3">
        Don't have account? <a href="register.php">Register</a>
    </div>
</div>
</body>
</html>