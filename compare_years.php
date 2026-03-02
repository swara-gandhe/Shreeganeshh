<?php
include 'config.php'; // database connection

// Get years from query string, default to last 2 years
$year1 = isset($_GET['year1']) ? intval($_GET['year1']) : date('Y') - 1;
$year2 = isset($_GET['year2']) ? intval($_GET['year2']) : date('Y');

// -------------------- NEW CUSTOMERS (by name) --------------------
$sql_new = "
SELECT *
FROM customers c2
WHERE c2.record_year = $year2
  AND NOT EXISTS (
      SELECT 1
      FROM customers c1
      WHERE c1.record_year = $year1
        AND TRIM(c1.name) = TRIM(c2.name)
  )
";

$result_new = $conn->query($sql_new);
$new_customers = [];
if($result_new){
    while($row = $result_new->fetch_assoc()){
        $new_customers[] = $row;
    }
}

// -------------------- LOST/OLD CUSTOMERS (by name) --------------------
$sql_lost = "
SELECT *
FROM customers c1
WHERE c1.record_year = $year1
  AND NOT EXISTS (
      SELECT 1
      FROM customers c2
      WHERE c2.record_year = $year2
        AND TRIM(c2.name) = TRIM(c1.name)
  )
";

$result_lost = $conn->query($sql_lost);
$lost_customers = [];
if($result_lost){
    while($row = $result_lost->fetch_assoc()){
        $lost_customers[] = $row;
    }
}

// -------------------- TOTAL CUSTOMERS PER YEAR --------------------
$sql_total = "
SELECT record_year, COUNT(*) AS total
FROM customers
WHERE record_year IN ($year1, $year2)
GROUP BY record_year
";

$total_result = $conn->query($sql_total);
$totals = [];
if($total_result){
    while($row = $total_result->fetch_assoc()){
        $totals[$row['record_year']] = $row['total'];
    }
}

// -------------------- RETURN JSON --------------------
echo json_encode([
    'year1' => $year1,
    'year2' => $year2,
    'totals' => $totals,
    'new_customers' => $new_customers,
    'new_count' => count($new_customers),
    'lost_customers' => $lost_customers,
    'lost_count' => count($lost_customers)
]);
?>
