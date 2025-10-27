<?php
require_once '../../includes/functions.php';

$functions = new Functions();

// Redirect to login if not logged in
if(!$functions->isAdminLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$id = $_GET['id'] ?? 0;

if($id) {
    $functions->deleteCategory($id);
}

header('Location: index.php');
exit;
?>
