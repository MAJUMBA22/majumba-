<?php
include 'db.php';
session_start();

if (!isset($_GET['order_id'])) {
    header("Location: shop.php");
    exit();
}

$order_id = mysqli_real_escape_string($conn, $_GET['order_id']);
$res = $conn->query("SELECT * FROM orders WHERE id = '$order_id'");

if ($res->num_rows == 0) {
    header("Location: shop.php");
    exit();
}

$order = $res->fetch_assoc();

// WEKA NAMBA YAKO YA WHATSAPP HAPA (Anza na 255...)
$admin_phone = "2557XXXXXXXX"; // Badilisha hii iwe namba yako ya WhatsApp
$message = "Habari Admin wa MAJUMBA, nimeagiza bidhaa #" . $order['id'] . " (" . $order['product_name'] . "). Naomba maelekezo ya ziada.";
$wa_link = "https://wa.me/" . $admin_phone . "?text=" . urlencode($message);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oda Imekamilika | Majumba Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .success-card { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: #fff; margin-top: 40px; }
        .icon-box { width: 80px; height: 80px; background: #d4edda; color: #198754; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 20px; }
        .order-info { background: #f8f9fa; border-radius: 15px; padding: 20px; border: 1px dashed #dee2e6; text-align: left; }
        .btn-whatsapp { background-color: #25D366; color: white; border-radius: 50px; padding: 12px; font-weight: bold; transition: 0.3s; border: none; }
        .btn-whatsapp:hover { background-color: #128C7E; color: white; transform: scale(1.02); }
        .btn-home { border-radius: 50px; padding: 12px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5 text-center">
            <div class="card success-card p-4 p-md-5">
                <div class="icon-box">✔</div>
                <h2 class="fw-bold text-dark">Asante Sana!</h2>
                <p class="text-muted">Oda yako imepokelewa na sasa inafanyiwa kazi.</p>
                
                <div class="order-info mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Namba ya Oda:</span>
                        <span class="fw-bold text-primary">#MAJ-<?php echo $order['id']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Bidhaa:</span>
                        <span class="fw-bold text-truncate" style="max-width: 180px;"><?php echo $order['product_name']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Kiasi:</span>
                        <span class="fw-bold text-success">Tsh <?php echo number_format($order['price']); ?></span>
                    </div>
                </div>

                <a href="<?php echo $wa_link; ?>" target="_blank" class="btn btn-whatsapp w-100 mb-3 shadow-sm">
                    <i class="fab fa-whatsapp me-2"></i> CHAT NA ADMIN WHATSAPP
                </a>

                <a href="shop.php" class="btn btn-outline-primary btn-home w-100 mb-4">
                    RUDI DUKANI
                </a>
                
                <p class="small text-muted mb-0">Maswali? Tupigie: <b>07XX XXX XXX</b></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>