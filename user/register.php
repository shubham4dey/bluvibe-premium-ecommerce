<?php

include '../config/db.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users(name,email,password)
        VALUES(?,?,?)
    ");

    $stmt->execute([$name,$email,$password]);

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Register - BLUVIBE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .register-box{
            width:400px;
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .brand{
            text-align:center;
            font-size:35px;
            font-weight:bold;
            margin-bottom:30px;
        }

        .brand span{
            color:#ff4d6d;
        }

        .btn-register{
            background:linear-gradient(to right,#ff416c,#ff4b2b);
            border:none;
            color:#fff;
            padding:12px;
            border-radius:10px;
            width:100%;
        }

    </style>

</head>

<body>

<div class="register-box">

    <div class="brand">
        BLU<span>VIBE</span>
    </div>

    <form method="POST">

        <div class="mb-3">

            <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Enter Name"
                required
            >

        </div>

        <div class="mb-3">

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter Email"
                required
            >

        </div>

        <div class="mb-3">

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter Password"
                required
            >

        </div>

        <button name="register" class="btn-register">
            Register
        </button>

    </form>

    <div class="text-center mt-3">

        Already have account?

        <a href="login.php">
            Login
        </a>

    </div>

</div>

</body>
</html>