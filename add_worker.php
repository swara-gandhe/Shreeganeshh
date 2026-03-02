<?php
include 'config.php'; // DB connection

if(isset($_POST['name'])){
    $name = $conn->real_escape_string($_POST['name']);
    $contact = $conn->real_escape_string($_POST['contact'] ?? '');

    if($name != ''){
        $conn->query("INSERT INTO workers (name, contact) VALUES ('$name', '$contact')");
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false, 'msg'=>'Name is required']);
    }
} else {
    echo json_encode(['success'=>false, 'msg'=>'Invalid request']);
}
?>
