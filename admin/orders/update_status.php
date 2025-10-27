<?php
require_once '../../includes/functions.php';

$functions = new Functions();

// Redirect to login if not logged in
if(!$functions->isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$order_id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';

if($order_id && $status) {
    $functions->updateOrderStatus($order_id, $status);
}

header('Location: index.php');
exit;
?>
