<?php
require_once "database.php";
if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
?>