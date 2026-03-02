<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

define('FPDF_FONTPATH', __DIR__ . '/fpdf/font/');
require('fpdf/fpdf.php');
include 'config.php';

// Get filters
$year = $_GET['year'] ?? '';
$city = $_GET['city'] ?? '';

// SQL query
$sql = "SELECT * FROM customers WHERE 1=1";
$params = [];
$types = '';

if($year !== ''){
    $sql .= " AND record_year = ?";
    $params[] = $year;
    $types .= 's';
}

if($city !== ''){
    $sql .= " AND city = ?";
    $params[] = $city;
    $types .= 's';
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    if(count($params) == 1){
        $stmt->bind_param($types, $params[0]);
    } elseif(count($params) == 2){
        $stmt->bind_param($types, $params[0], $params[1]);
    }
}

$stmt->execute();
$result = $stmt->get_result();

// PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

$title = "Customer Records";
if($year && $city){
    $title .= " - $city ($year)";
} elseif($year){
    $title .= " - $year";
} elseif($city){
    $title .= " - $city";
}

$pdf->Cell(0,10,$title,0,1,'C');
$pdf->Ln(5);

// Table Header
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,10,'S.No',1,0,'C');
$pdf->Cell(30,10,'Name',1,0,'C');
$pdf->Cell(25,10,'City',1,0,'C');
$pdf->Cell(25,10,'Contact',1,0,'C');
$pdf->Cell(30,10,'Model',1,0,'C');
$pdf->Cell(20,10,'Price',1,0,'C');
$pdf->Cell(25,10,'Custom',1,0,'C');
$pdf->Cell(20,10,'Year',1,1,'C');

// Rows
$pdf->SetFont('Arial','',12);
$sn = 1;
while($row = $result->fetch_assoc()){
    $pdf->Cell(10,10,$sn++,1,0,'C');
    $pdf->Cell(30,10,$row['name'],1,0,'C');
    $pdf->Cell(25,10,$row['city'],1,0,'C');
    $pdf->Cell(25,10,$row['contact'],1,0,'C');
    $pdf->Cell(30,10,$row['model'],1,0,'C');
    $pdf->Cell(20,10,$row['price'],1,0,'C');
    $pdf->Cell(25,10,$row['custom'],1,0,'C');
    $pdf->Cell(20,10,$row['record_year'],1,1,'C');
}

// Output
$pdf->Output('D','Customer_Records.pdf');
exit;
?>
