<?php
require_once '../includes/functions.php';

$functions = new Functions();
$functions->logout();

header('Location: login.php');
exit;
?>
