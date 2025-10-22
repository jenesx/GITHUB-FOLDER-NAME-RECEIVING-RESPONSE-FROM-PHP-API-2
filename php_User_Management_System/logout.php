<?php
session_start();
require_once 'db_config.php';

$_SESSION = [];
session_unset();
session_destroy();

header('Location: login.php');
exit;
?>
