<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Mapokezi ya data
    $u_id = $_SESSION['user_id'];
    $p_id = mysqli_real_escape_string($conn, $_POST['p_id']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $loc = mysqli_real_escape_string($conn, $_POST['location']);

    // 2. Kupata bei na jina la bidhaa
    $p_query = $conn->query("SELECT name, price FROM products WHERE id = '$p_id'");
    $p_data = $p_query->fetch_assoc();
    $p_name = $p_data['name'];
    $p_price = $p_data['price'];

    // 3. AUTO-REPAIR: Kuhakikisha database ina kila kitu kinachohitajiwa
    $conn->query("ALTER TABLE orders ADD COLUMN IF NOT EXISTS product_name VARCHAR(255) AFTER user_id");
    $conn->query("ALTER TABLE orders ADD COLUMN IF NOT EXISTS price DECIMAL(10,2) AFTER product_name");
    $conn->query("ALTER TABLE orders ADD COLUMN IF NOT EXISTS customer_phone VARCHAR(20) AFTER price");
    $conn->query("ALTER TABLE orders ADD COLUMN IF NOT EXISTS location VARCHAR(255) AFTER customer_phone");

    // 4. Kuhifadhi Oda
    $sql = "INSERT INTO orders (user_id, product_name, price, customer_phone, location) 
            VALUES ('$u_id', '$p_name', '$p_price', '$phone', '$loc')";

    if ($conn->query($sql) === TRUE) {
        // Tunachukua ID ya oda iliyoingia sasa hivi
        $last_id = $conn->insert_id;
        
        // Tunampeleka mteja kwenye ukurasa wa risiti tukiwa na ID ya oda yake
        header("Location: checkout_success.php?order_id=" . $last_id);
        exit();
    } else {
        die("Kuna hitilafu wakati wa kuhifadhi: " . $conn->error);
    }
} else {
    header("Location: shop.php");
    exit();
}
?>