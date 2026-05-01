<?php
session_start();
session_destroy();
header("Location: /urban-wildlife/public/index.php");
exit();
?>