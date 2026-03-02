<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1️⃣ Collect POST data safely
    $name   = trim($_POST['name']);
    $city   = trim($_POST['city']);
    $contact= trim($_POST['contact']);
    $model  = trim($_POST['model']);
    $price  = trim($_POST['price']);
    $custom = trim($_POST['custom']);
    $year   = trim($_POST['record_year']);

    // 2️⃣ CLOUDINARY UPLOAD
    $image_url = ""; // default empty

    if (!empty($_FILES['image']['tmp_name'])) {

        // Cloudinary API Credentials
        $cloud_name = "dvzgccdxb";
        $api_key    = "967652622961637";
        $api_secret = "GMlntGHbGxd2T5jXM7xqQx0NiM4";

        $file = $_FILES['image']['tmp_name'];
        $timestamp = time();
        $signature = sha1("timestamp=$timestamp$api_secret");

        $data = [
            "file" => new CURLFile($file),
            "api_key" => $api_key,
            "timestamp" => $timestamp,
            "signature" => $signature,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.cloudinary.com/v1_1/$cloud_name/image/upload");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            echo "❌ CURL Error: $err";
            exit();
        }

        $responseData = json_decode($response, true);
        if (isset($responseData['secure_url'])) {
            $image_url = $responseData['secure_url'];
        } else {
            echo "❌ Cloudinary Upload Failed!";
            print_r($responseData);
            exit();
        }
    }

    // 3️⃣ Get max year_id for this year
    $result = $conn->query("SELECT MAX(year_id) as max_id FROM customers WHERE record_year='$year'");
    $row = $result->fetch_assoc();
    $year_id = $row['max_id'] ? $row['max_id'] + 1 : 1;

    // 4️⃣ Insert into database using prepared statement
    $stmt = $conn->prepare("INSERT INTO customers (name, city, contact, model, price, custom, record_year, image, year_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssi", $name, $city, $contact, $model, $price, $custom, $year, $image_url, $year_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Customer Order Saved Successfully!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
