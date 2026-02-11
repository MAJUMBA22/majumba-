<?php
include 'db.php';
session_start();

// 1. ULINZI: Hakikisha admin pekee ndiye anayeingia
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// 2. AUTO-REPAIR: Inaongeza sehemu ya picha kwenye database kama haipo
$conn->query("ALTER TABLE products ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT 'default.jpg' AFTER category");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    
    // LOGIC YA KUPANDISHA PICHA (IMAGE UPLOAD)
    $target_dir = "uploads/";
    // Tunapa picha jina la kipekee kwa kutumia muda (time) ili picha zisifanane majina
    $image_file = time() . "_" . basename($_FILES["product_image"]["name"]);
    $target_file = $target_dir . $image_file;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Angalia kama kweli ni picha
    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            // Kama picha imepanda, hifadhi taarifa kwenye database
            $sql = "INSERT INTO products (name, brand, price, category, image) 
                    VALUES ('$name', '$brand', '$price', '$cat', '$image_file')";
            
            if ($conn->query($sql)) {
                echo "<script>alert('Hongera! Bidhaa na Picha vimehifadhiwa.'); window.location.href='admin_dashboard.php';</script>";
            } else {
                echo "Hitilafu ya Database: " . $conn->error;
            }
        } else {
            echo "<script>alert('Samahani, picha imeshindwa kupanda kwenye folder la uploads.');</script>";
        }
    } else {
        echo "<script>alert('Faili unalojaribu kuweka siyo picha halali.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ongeza Bidhaa Mpya | MAJUMBA PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-label { font-weight: 600; color: #4b5563; font-size: 0.9rem; }
        .btn-save { background: #1a237e; border: none; padding: 12px; border-radius: 12px; font-weight: bold; transition: 0.3s; }
        .btn-save:hover { background: #283593; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">Weka Bidhaa Mpya</h2>
                <p class="text-muted">Jaza maelezo na weka picha halisi ya bidhaa</p>
            </div>
            
            <div class="card card-custom p-4 p-md-5 bg-white">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Jina la Bidhaa</label>
                        <input type="text" name="name" class="form-control" placeholder="Mfano: iPhone 15 Pro Max" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control" placeholder="Apple" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bei (Tsh)</label>
                            <input type="number" name="price" class="form-control" placeholder="2500000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Aina ya Bidhaa (Category)</label>
                        <select name="category" class="form-select" required>
                            <option value="Smartphone">Smartphone</option>
                            <option value="Laptop">Laptop</option>
                            <option value="Accessories">Accessories</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-primary"><i class="fas fa-image me-2"></i>Chagua Picha ya Bidhaa</label>
                        <input type="file" name="product_image" class="form-control" accept="image/*" required>
                        <div class="form-text mt-1 small">Tumia picha zenye mwanga mzuri kwa mvuto zaidi.</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-save w-100 mb-3">
                        <i class="fas fa-check-circle me-2"></i> HIFADHI BIDHAA
                    </button>
                    
                    <div class="text-center">
                        <a href="admin_dashboard.php" class="text-decoration-none small fw-bold text-muted">
                            <i class="fas fa-arrow-left me-1"></i> Rudi kwenye Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>