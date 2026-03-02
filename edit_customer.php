<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    die("No customer ID specified.");
}

$id = (int)$_GET['id'];

// Fetch customer
$result = $conn->query("SELECT * FROM customers WHERE id = $id");
if($result->num_rows == 0){
    die("Customer not found.");
}
$customer = $result->fetch_assoc();

// Handle update
if(isset($_POST['update'])){
    $name = $conn->real_escape_string($_POST['name']);
    $city = $conn->real_escape_string($_POST['city']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $model = $conn->real_escape_string($_POST['model']);
    $price = $conn->real_escape_string($_POST['price']);
    $customization = $conn->real_escape_string($_POST['custom']);

    $update_sql = "UPDATE customers SET 
                    name='$name',
                    city='$city',
                    contact='$contact',
                    model='$model',
                    price='$price',
                    custom='$customization'
                   WHERE id=$id";

    if($conn->query($update_sql)){
        // Use session flag for redirect + SweetAlert
        $_SESSION['update_success'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['update_error'] = "Failed to update customer: ".$conn->error;
        header("Location: edit_customer.php?id=$id");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Customer - Shree Ganesh</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    font-family: 'Lora', serif;
    background: #f5f0e6;
    padding: 15px;
}
.container {
    max-width: 100%;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h3 {
    font-family: 'Cinzel', serif;
    color: #6b2000;
    margin-bottom: 20px;
    text-align: center;
}
.form-label {
    font-weight: 500;
}
.btn-update {
    background-color: #b8860b;
    border: none;
    color: #fff;
    width: 100%;
}
.btn-update:hover {
    background-color: #6b2000;
}
@media (max-width: 576px) {
    body { padding: 10px; }
    .container { padding: 15px; }
}
</style>
</head>
<body>

<div class="container">
    <h3>Edit Customer</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Customer Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($customer['city']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($customer['contact']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Model Name</label>
            <input type="text" name="model" class="form-control" value="<?php echo htmlspecialchars($customer['model']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($customer['price']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Customization</label>
            <textarea name="custom" class="form-control" rows="3"><?php echo htmlspecialchars($customer['custom']); ?></textarea>
        </div>

   <div class="mb-3">
    <label class="form-label">Record Year</label>
    <input type="text" name="record_year" class="form-control" 
           value="<?php echo htmlspecialchars($customer['record_year']); ?>" required>
</div>

        <button type="submit" name="update" class="btn btn-update">Update Customer</button>
    </form>
</div>

</body>
</html>
