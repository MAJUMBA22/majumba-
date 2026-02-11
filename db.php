<?php
// 1. Taarifa za sifa za seva ya database (Configuration)
$host = "localhost";    // Seva ya ndani (Localhost)
$user = "root";         // Mtumiaji mkuu wa XAMPP
$pass = "";             // Password kwa kawaida huwa haina kitu (empty)
$dbname = "electronics_db"; // Jina la database tuliyoitengeneza

// 2. Kuanzisha muunganisho kwa kutumia MySQLi extension
$conn = new mysqli($host, $user, $pass, $dbname);

// 3. Kuhakiki kama muunganisho umefanikiwa (Error Handling)
if ($conn->connect_error) {
    // Ikitokea kosa, mfumo utasimama na kuonyesha sababu
    die("Mawasiliano na Database yamefeli: " . $conn->connect_error);
}

// 4. Kuweka mpangilio wa lugha/herufi (Charset)
// Hii inahakikisha alama na herufi maalum zinahifadhiwa vizuri
$conn->set_charset("utf8mb4");

// Ukurasa huu hautatoa ujumbe wowote ukifunguliwa ukiwa sawa,
// hii inasaidia unapoiunganisha (include) kwenye kurasa nyingine.
?>