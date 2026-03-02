<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    $_SESSION['update_error'] = "No customer ID specified.";
    header("Location: dashboard.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch the customer first
$result = $conn->query("SELECT * FROM customers WHERE id = $id");
if($result->num_rows == 0){
    $_SESSION['update_error'] = "Customer not found.";
    header("Location: dashboard.php");
    exit();
}

$customer = $result->fetch_assoc();

// Insert into deleted_customers
$insert_sql = "INSERT INTO deleted_customers (name, city, contact, model, price, custom, record_year)
               VALUES ('".$customer['name']."', '".$customer['city']."', '".$customer['contact']."',
                       '".$customer['model']."', '".$customer['price']."', '".$customer['custom']."',
                       '".$customer['record_year']."')";

if($conn->query($insert_sql)){
    // Delete from original table
    $conn->query("DELETE FROM customers WHERE id = $id");

    // --- NEW: Renumber IDs automatically ---
    $conn->query("SET @count = 0");
    $conn->query("UPDATE customers SET id = (@count := @count + 1) ORDER BY id");

    // Reset AUTO_INCREMENT to the next value
    $result_max = $conn->query("SELECT MAX(id) AS max_id FROM customers");
    $row_max = $result_max->fetch_assoc();
    $next_id = $row_max['max_id'] + 1;
    $conn->query("ALTER TABLE customers AUTO_INCREMENT = $next_id");

    $_SESSION['update_success'] = "Customer moved to deleted records and IDs renumbered!";
} else {
    $_SESSION['update_error'] = "Failed to delete customer: ".$conn->error;
}

header("Location: dashboard.php");
exit();
?>
