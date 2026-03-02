<?php
include 'config.php';

if(!isset($_GET['id'])) die("No ID specified.");
$id = (int)$_GET['id'];

// Step 1: Delete the row
$conn->query("DELETE FROM customers WHERE id = $id");

// Step 2: Reorder IDs in the database
$conn->query("SET @num := 0");
$conn->query("UPDATE customers SET id = (@num := @num + 1) ORDER BY id");

// Step 3: Reset AUTO_INCREMENT to the next available number
$result = $conn->query("SELECT MAX(id) AS max_id FROM customers");
$row = $result->fetch_assoc();
$next_id = $row['max_id'] + 1;
$conn->query("ALTER TABLE customers AUTO_INCREMENT = $next_id");

echo "Database IDs reordered successfully!";
?>
