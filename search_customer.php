<?php
header("Content-Type: application/json");
error_reporting(0); // Prevent warnings from breaking JSON

// DATABASE CONNECTION (InfinityFree)
$host = "sql101.infinityfree.com";
$user = "if0_40647490";
$pass = "swara12october";
$db   = "if0_40647490_shreeganesh";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "DB connection failed: " . $conn->connect_error
    ]);
    exit();
}

// CHECK INPUTS
if (!isset($_GET['name']) || !isset($_GET['year'])) {
    echo json_encode(["status" => "error", "message" => "Name or year not received"]);
    exit();
}

$name = strtolower(trim($_GET['name']));
$year = trim($_GET['year']);

$stmt = $conn->prepare("
    SELECT DISTINCT name, city, contact, model, price, custom, record_year, image
    FROM customers 
    WHERE LOWER(name) LIKE ? AND record_year = ?
");

$likeName = "%$name%";
$stmt->bind_param("ss", $likeName, $year);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["status" => "not_found"]);
    exit();
}

$rows = [];
$seen = [];

while ($row = $result->fetch_assoc()) {
    $key = strtolower($row['name']) . "_" . $row['record_year'];
    if (isset($seen[$key])) continue;
    $seen[$key] = true;
    $rows[] = $row;
}

echo json_encode(["status" => "success", "data" => $rows]);

$conn->close();
?>
