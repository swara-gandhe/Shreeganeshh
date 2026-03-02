<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Me - Ganpati Idols</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Lora', serif;
            background: #f5f0e6;
        }

        /* Navbar */
        .navbar-brand {
            font-family: 'Cinzel', serif;
            font-size: 28px;
            font-weight: bold;
            color: #6b2000 !important;
        }

        .nav-link {
            font-family: 'Cinzel', serif;
            color: #6b2000 !important;
            margin-right: 15px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #b8860b !important;
        }

        /* Form Section */
        .form-section {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
            border-top: 8px solid #b8860b;
        }

        .form-section h2 {
            font-family: 'Cinzel', serif;
            color: #6b2000;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .form-label {
            font-weight: 600;
            color: #6b2000;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #c9a36b;
            padding: 10px;
        }

        .btn-royal {
            background: #6b2000;
            color: white;
            padding: 10px 30px;
            border-radius: 8px;
            border: none;
            font-family: 'Cinzel', serif;
            transition: 0.3s;
        }

        .btn-royal:hover {
            background: #b8860b;
        }

        /* File Upload Styling */
.file-upload {
    border: 1px solid #c9a36b;
    background: #fff8ef;
    padding: 12px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}

.file-upload:hover {
    background: #f2e2c8;
}

.file-upload::-webkit-file-upload-button {
    background: #6b2000;
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-family: 'Cinzel', serif;
    transition: 0.3s;
}

.file-upload::-webkit-file-upload-button:hover {
    background: #b8860b;
}
.navbar-toggler {
    border-color: #6b2000;
}
.navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(107,32,0, 1)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}

    </style>
</head>

<body>
<!--header-->
<?php include('header.php')?>

    <!-- FORM SECTION -->
    <div class="container my-5">
        <div class="form-section">
            <h2 class="text-center">Customer Order Form</h2>

            <form action="insert.php" method="POST" enctype="multipart/form-data" class="mt-4">
    <div class="row g-4">

        <div class="col-md-6">
            <label class="form-label">Customer Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Customer City</label>
            <input type="text" name="city" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Customer Contact No.</label>
            <input type="tel" name="contact" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Model Name</label>
            <input type="text" name="model" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Customization Requested</label>
            <input type="text" name="custom" class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Record Year</label>
            <input type="number" name="record_year" class="form-control" required>
        </div>

        <div class="col-md-6">
           <label class="form-label">Upload Image</label>
    <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <div class="col-12 text-center mt-3">
            <button type="submit" class="btn-royal">Submit Order</button>
        </div>

    </div>
</form>

<!-- Bootstrap JS (Required for Navbar Toggle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
