<?php
include "../config/db.php";

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .register-form {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }

        .register-form h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .register-form .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        .register-form .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 10px rgba(37,117,252,0.3);
        }

        .register-form .btn-success {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            background: #2575fc;
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .register-form .btn-success:hover {
            background: #6a11cb;
        }

        .register-form small {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #666;
        }
    </style>
</head>
<body>
    <form method="POST" class="register-form">
        <h2>Register</h2>
        <input name="name" placeholder="Name" class="form-control" required>
        <input name="email" placeholder="Email" class="form-control" required>
        <input type="password" name="password" placeholder="Password" class="form-control" required>
        <button class="btn btn-success">Register</button>
        <small>Already have an account? <a href="login.php">Login here</a></small>
    </form>
</body>
</html>
