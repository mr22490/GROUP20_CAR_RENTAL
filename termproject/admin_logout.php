<?php
session_start();
session_unset();
session_destroy();
header("Location: admin_logout_confirm.php");
exit;
?>