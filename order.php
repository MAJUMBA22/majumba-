<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// 1. Kamata ID ya bidhaa kutoka Shop.php
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $p_id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = $conn->query("SELECT * FROM products WHERE id = '$p_id'");
    
    if ($res->num_rows > 0) {
        $product = $res->fetch_assoc();
    } else {
        header("Location: shop.php");
        exit();
    }
} else {
    // Kama mtu akifungua order.php bila kuchagua bidhaa, mrudishe shop
    header("Location: shop.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamilisha Oda | Majumba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .checkout-box { background: white; border-radius: 25px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); border: none; }
        .product-info { background: #f8f9fa; border-radius: 15px; padding: 20px; border-left: 6px solid #198754; }
        .input-custom { padding: 12px; border-radius: 10px; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card checkout-box p-4">
                <h3 class="fw-bold mb-4 text-center">Kamilisha Oda yako</h3>
                
                <div class="product-info mb-4">
                    <small class="text-muted d-block">Bidhaa unayoinunua:</small>
                    <h5 class="fw-bold mb-1"><?php echo $product['name']; ?></h5>
                    <div class="text-success fw-bold fs-5">Tsh <?php echo number_format($product['price']); ?></div>
                </div>

                <form action="order_process.php" method="POST">
                    <input type="hidden" name="p_id" value="<?php echo $product['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Namba ya Simu (Utapigiwa hapa)</label>
                        <input type="text" name="phone" class="form-control input-custom" placeholder="07XXXXXXXX" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Mahali Unapoishi (Mkoa/Wilaya)</label>
                        <input type="text" name="location" class="form-control input-custom" placeholder="Mfano: Dar, Kinondoni" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 p-3 fw-bold shadow-sm" style="border-radius: 12px;">
                        THIBITISHA NA AGIZA
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="shop.php" class="text-decoration-none text-muted small">← Ghairi na Rudi Nyuma</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>