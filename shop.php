<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majumba Store | Bidhaa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .product-card { 
            border: none; border-radius: 20px; transition: 0.3s; 
            background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
        .img-container { height: 220px; display: flex; align-items: center; justify-content: center; padding: 15px; }
        .img-container img { max-height: 100%; max-width: 100%; border-radius: 15px; }
        .price-tag { font-size: 1.3rem; font-weight: 800; color: #0d6efd; }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">MAJUMBA STORE</a>
        <span class="text-muted small">Habari, <?php echo $_SESSION['full_name']; ?></span>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <?php while($row = $result->fetch_assoc()): 
            $img = ($row['category'] == 'Smartphone') 
                ? "https://images.pexels.com/photos/404280/pexels-photo-404280.jpeg?auto=compress&cs=tinysrgb&w=400" 
                : "https://images.pexels.com/photos/18105/pexels-photo.jpg?auto=compress&cs=tinysrgb&w=400";
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100 p-2">
                <div class="img-container">
                    <img src="<?php echo $img; ?>" alt="Product">
                </div>
                <div class="card-body text-center">
                    <p class="text-muted small mb-1"><?php echo $row['brand']; ?></p>
                    <h6 class="fw-bold text-truncate"><?php echo $row['name']; ?></h6>
                    <p class="price-tag">Tsh <?php echo number_format($row['price']); ?></p>
                    
                    <a href="order.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100 fw-bold rounded-pill">
                        Agiza Sasa
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>