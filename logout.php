<?php
// Anza session ili uweze kuifuta
session_start();

// Futa data zote za session (kama user_id, jina, n.k.)
session_unset();

// Haribu session yote kabisa kwenye server
session_destroy();

// Mrudishe mtumiaji kwenye ukurasa wa Login (Hakikisha faili linaitwa login.php)
header("Location: login.php");
exit();
?>