<?php
// 1. Unganisha na Database na kuanzisha Session
include 'db.php';
session_start();

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Kupokea data na kuzisafisha ili kuzuia wadukuzi
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 3. Command ya uhakiki (Query)
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    // 4. Kama mtumiaji amepatikana
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Hifadhi taarifa kwenye Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        // 5. Mpeleke mtumiaji kwenye index.php
        header("Location: index.php");
        exit(); 
    } else {
        // Kama amekosea taarifa
        $error_msg = "Barua pepe au Nywila si sahihi!";
    }
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MAJUMBA</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-container { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 350px; 
        }
        h2 { text-align: center; color: #1c1e21; margin-bottom: 20px; }
        .error-msg { 
            background-color: #ffebe8; 
            border: 1px solid #dd3c10; 
            color: #dd3c10; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 15px; 
            font-size: 14px; 
            text-align: center;
        }
        input { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 1px solid #dddfe2; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-size: 16px;
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background-color: #0866ff; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            font-size: 18px; 
            font-weight: bold; 
            cursor: pointer; 
        }
        button:hover { background-color: #0551cc; }
        .footer { text-align: center; margin-top: 20px; font-size: 14px; color: #606770; }
        .footer a { color: #0866ff; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Ingia MAJUMBA</h2>

    <?php if($error_msg): ?>
        <div class="error-msg"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Barua pepe" required>
        <input type="password" name="password" placeholder="Nywila" required>
        <button type="submit">Ingia Sasa</button>
    </form>

    <div class="footer">
        Huna akaunti? <a href="register.php">Jisajili hapa</a>
    </div>
</div>

</body>
</html>