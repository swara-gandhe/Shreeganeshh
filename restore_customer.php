<?php
session_start();
include 'config.php';

// Only admin can access
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if(!isset($_GET['id'])){
    $_SESSION['update_error'] = "No customer ID specified.";
    header("Location: deleted_customers.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch deleted customer
$stmt = $conn->prepare("SELECT * FROM deleted_customers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    $_SESSION['update_error'] = "Deleted customer not found.";
    header("Location: deleted_customers.php");
    exit();
}

$customer = $result->fetch_assoc();
$stmt->close();

// Restore to original table using prepared statement
$insert_stmt = $conn->prepare("INSERT INTO customers (name, city, contact, model, price, custom, record_year) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
$insert_stmt->bind_param(
    "sssssss",
    $customer['name'],
    $customer['city'],
    $customer['contact'],
    $customer['model'],
    $customer['price'],
    $customer['custom'],
    $customer['record_year']
);

if($insert_stmt->execute()){
    // Delete from deleted_customers
    $delete_stmt = $conn->prepare("DELETE FROM deleted_customers WHERE id = ?");
    $delete_stmt->bind_param("i", $id);
    $delete_stmt->execute();
    $delete_stmt->close();

    $_SESSION['update_success'] = "Customer restored successfully!";
} else {
    $_SESSION['update_error'] = "Failed to restore customer: " . $insert_stmt->error;
}

$insert_stmt->close();
$conn->close();

// Redirect back
header("Location: deleted_customers.php");
exit();
?>
