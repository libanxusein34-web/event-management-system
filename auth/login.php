<?php 
session_start();
include "../config/db.php";

$error = "";

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user by email
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name']; // <-- Add this line

        // Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height:90vh;">
    <div class="card" style="max-width:420px; width:100%;">
        
        <h3 class="text-center mb-3">🔐 Login</h3>
        <p class="text-center text-muted mb-4">
            Welcome back! Please login to continue.
        </p>

        <?php if ($error) { ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary">Login</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">
                Don’t have an account?
                <a href="register.php" class="text-decoration-none fw-semibold">
                    Register
                </a>
            </small>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
