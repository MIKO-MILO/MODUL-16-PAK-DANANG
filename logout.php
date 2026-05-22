<?php
session_start();
session_unset();
session_destroy();

echo "Anda telah logout <br>";
echo "<a href='login.php'>Kembali ke halaman login</a>";
exit();
?>