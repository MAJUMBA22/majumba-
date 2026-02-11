<?php
// 1. Unganisha na Database
include 'db.php';

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Kupokea data na KUZISAFISHA (Hapa ndipo palikuwa na kosa)
    // Tumeshaondoa neno "with" na kuweka jina sahihi la function
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 
    
    // 3. Angalia kama email tayari ipo
    $checkEmail = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        $error_msg = "Samahani, email hii tayari imeshasajiliwa!";
    } else {
        // 4. Ingiza mtumiaji mpya
        $sql = "INSERT INTO users (full_name, email, password, role) 
                VALUES ('$full_name', '$email', '$password', 'customer')";

        if ($conn->query($sql) === TRUE) {
            $success_msg = "Usajili umefanikiwa! Unahamishiwa kwenye Login...";
            // Inampeleka login.php baada ya sekunde 2
            header("refresh:2;url=login.php");
        } else {
            $error_msg = "Kuna tatizo limetokea: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Sajili Akaunti - MAJUMBA</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        .msg { padding: 10px; margin-bottom: 10px; border-radius: 5px; text-align: center; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="box">
    <h2 style="text-align: center;">Jisajili</h2>

    <?php if($success_msg) echo "<div class='msg success'>$success_msg</div>"; ?>
    <?php if($error_msg) echo "<div class='msg error'>$error_msg</div>"; ?>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Jina Kamili" required>
        <input type="email" name="email" placeholder="Barua Pepe" required>
        <input type="password" name="password" placeholder="Nywila (Password)" required>
        <button type="submit">Sajili Sasa</button>
    </form>
    <p style="text-align: center;">Tayari una akaunti? <a href="login.php">Ingia</a></p>
</div>

</body>
</html>