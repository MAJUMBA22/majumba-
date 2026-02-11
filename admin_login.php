<?php
include 'db.php';
session_start();

// Auto-repair: Hakikisha table ya admins ipo
$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)");

// Ongeza admin wa kwanza kama hayupo (Username: admin, Password: admin123)
$check_admin = $conn->query("SELECT * FROM admins WHERE username = 'admin'");
if ($check_admin->num_rows == 0) {
    $pass = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password) VALUES ('admin', '$pass')");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM admins WHERE username = '$user'");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_dashboard.php");
            exit();
        } else { $error = "Nywila (Password) si sahihi!"; }
    } else { $error = "Username haipatikani!"; }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | MAJUMBA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a237e; display: flex; align-items: center; height: 100vh; }
        .login-card { border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <h3 class="text-center fw-bold mb-4">Admin Access</h3>
                <?php if(isset($error)) echo "<div class='alert alert-danger small'>$error</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">INGIA DASHBOARD</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>