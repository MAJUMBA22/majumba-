<?php
include 'db.php';
session_start();

// 1. ULINZI
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// 2. TAKWIMU (ANALYTICS)
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$pending_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'Pending' OR status IS NULL")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(price) as total FROM orders WHERE status = 'Confirmed'")->fetch_assoc()['total'];
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

// Logic ya Confirm
if (isset($_GET['confirm_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['confirm_id']);
    $conn->query("UPDATE orders SET status = 'Confirmed' WHERE id = '$id'");
    header("Location: admin_dashboard.php");
}

$orders_result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
$products_result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>MAJUMBA PRO | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Inter', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0; }
        .nav-link { color: #94a3b8; border-radius: 8px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: #334155; color: white; }
        .stat-card { border: none; border-radius: 12px; transition: 0.3s; }
        .icon-box { width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar d-none d-md-block">
            <h4 class="fw-bold mb-5 mt-2 text-white">MAJUMBA PRO</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="admin_dashboard.php" class="nav-link active"><i class="fas fa-th-large me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="admin_add_product.php" class="nav-link"><i class="fas fa-plus me-2"></i> Bidhaa Mpya</a></li>
                <li class="nav-item mt-5"><a href="logout.php" class="nav-link text-warning"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>

        <div class="col-md-10 p-4">
            <h2 class="fw-bold mb-4">Muhtasari wa Biashara</h2>

            <div class="row g-3 mb-5">
                <div class="col-md-3">
                    <div class="card stat-card bg-primary text-white p-3">
                        <div class="d-flex justify-content-between">
                            <div><small>Jumla ya Oda</small><h2 class="fw-bold mb-0"><?php echo $total_orders; ?></h2></div>
                            <div class="icon-box"><i class="fas fa-shopping-bag"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-warning text-dark p-3">
                        <div class="d-flex justify-content-between">
                            <div><small>Oda Mpya (Pending)</small><h2 class="fw-bold mb-0"><?php echo $pending_orders; ?></h2></div>
                            <div class="icon-box"><i class="fas fa-clock"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-success text-white p-3">
                        <div class="d-flex justify-content-between">
                            <div><small>Mapato (Confirmed)</small><h3 class="fw-bold mb-0">Tsh <?php echo number_format($total_revenue ?: 0); ?></h3></div>
                            <div class="icon-box"><i class="fas fa-hand-holding-usd"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card bg-dark text-white p-3">
                        <div class="d-flex justify-content-between">
                            <div><small>Bidhaa Zilizopo</small><h2 class="fw-bold mb-0"><?php echo $total_products; ?></h2></div>
                            <div class="icon-box"><i class="fas fa-boxes"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-5" style="border-radius: 15px;">
                <div class="card-header bg-white py-3"><b>Oda za Hivi Karibuni</b></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>ID</th><th>Bidhaa</th><th>Simu</th><th>Hali</th><th>Kitendo</th></tr></thead>
                        <tbody>
                            <?php while($row = $orders_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><b><?php echo $row['product_name']; ?></b></td>
                                <td><?php echo $row['customer_phone']; ?></td>
                                <td><span class="badge <?php echo $row['status']=='Confirmed'?'bg-success':'bg-warning'; ?> rounded-pill"><?php echo $row['status']?:'Pending'; ?></span></td>
                                <td>
                                    <?php if($row['status'] != 'Confirmed'): ?>
                                        <a href="?confirm_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success rounded-pill">Confirm</a>
                                    <?php endif; ?>
                                    <a href="https://wa.me/<?php echo str_replace(['+',' '],'',$row['customer_phone']); ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3">Chat</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <b>Orodha ya Bidhaa Dukani</b>
                    <a href="admin_add_product.php" class="btn btn-primary btn-sm rounded-pill">+ Ongeza Mpya</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>ID</th><th>Jina la Bidhaa</th><th>Brand</th><th>Bei</th><th>Kitendo</th></tr></thead>
                        <tbody>
                            <?php while($p_row = $products_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $p_row['id']; ?></td>
                                <td><b><?php echo $p_row['name']; ?></b></td>
                                <td><?php echo $p_row['brand']; ?></td>
                                <td class="text-primary fw-bold">Tsh <?php echo number_format($p_row['price']); ?></td>
                                <td>
                                    <a href="admin_remove_product.php?id=<?php echo $p_row['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger px-3 rounded-pill"
                                       onclick="return confirm('Je, una uhakika unataka kufuta bidhaa hii?')">
                                       <i class="fas fa-trash-alt me-1"></i> Futa
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>