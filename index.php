<?php
include 'db.php';
session_start();

// Kama haku-login, mrudishe login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karibu MAJUMBA STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }
        .hero-section { margin-top: 100px; text-align: center; }
        .welcome-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-custom { padding: 12px 30px; border-radius: 50px; font-weight: bold; transition: 0.3s; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">MAJUMBA STORE</a>
        <div class="d-flex">
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill">Ondoka (Logout)</a>
        </div>
    </div>
</nav>

<div class="container hero-section">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card welcome-card p-5 text-center">
                <h1 class="fw-bold mb-3">Karibu, <?php echo $_SESSION['full_name']; ?>!</h1>
                <p class="text-muted mb-4">Pata bidhaa bora za kielektroniki kama Smartphone na Laptop kwa bei nafuu zaidi nchini Tanzania.</p>
                
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="shop.php" class="btn btn-primary btn-custom shadow">Anza Kununua</a>
                    <a href="admin_dashboard.php" class="btn btn-outline-dark btn-custom">Admin Panel</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>