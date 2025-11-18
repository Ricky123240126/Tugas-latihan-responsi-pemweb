<?php
session_start();
session_destroy();
header("location: menuLogin.php");
exit();
?>