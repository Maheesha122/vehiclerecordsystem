<?php
session_start();
session_destroy();
header("location: ../user/register.php");
exit();
?>