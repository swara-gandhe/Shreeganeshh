<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];

if($conn->query("DELETE FROM deleted_customers WHERE id = $id")){
    $_SESSION['update_success'] = "Customer permanently deleted!";
} else {
    $_SESSION['update_error'] = "Failed to delete: ".$conn->error;
}

// Redirect back to deleted_customers.php
header("Location: deleted_customers.php");
exit();
?>
