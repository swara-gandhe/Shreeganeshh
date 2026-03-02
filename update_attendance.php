<?php
include 'config.php';

$worker_id = $_POST['worker_id'] ?? '';
$date      = $_POST['date'] ?? '';
$status    = $_POST['status'] ?? '';

if(!$worker_id || !$date){
    echo json_encode(['success'=>false, 'msg'=>'Missing data']);
    exit;
}

if($status == ''){
    // Delete entry when blank
    $conn->query("DELETE FROM worker_attendance WHERE worker_id=$worker_id AND date='$date'");
    echo json_encode(['success'=>true]);
    exit;
}

// Convert P/A/L → full words
if($status == 'P') $status = "Present";
if($status == 'A') $status = "Absent";
if($status == 'L') $status = "Leave";
if($status == 'H') $status = "Halfday";

// Check existing row
$check = $conn->query("SELECT id FROM worker_attendance 
                       WHERE worker_id=$worker_id AND date='$date'");

if($check->num_rows > 0){
    // Update
    $conn->query("UPDATE worker_attendance 
                  SET status='$status' 
                  WHERE worker_id=$worker_id AND date='$date'");
} else {
    // Insert
    $conn->query("INSERT INTO worker_attendance (worker_id, date, status)
                  VALUES ($worker_id, '$date', '$status')");
}

echo json_encode(['success'=>true]);
