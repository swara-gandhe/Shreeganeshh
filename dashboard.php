
<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}


// Get selected values
$year = $_GET['year'] ?? date("Y");
$city = $_GET['city'] ?? "";

// Build query
$query = "SELECT * FROM customers WHERE record_year='$year'";

if (!empty($city)) {
    $safe_city = $conn->real_escape_string($city);
    $query .= " AND city LIKE '%$safe_city%'";
}

$query .= " ORDER BY id ASC";

$customers = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Shree Ganesh</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- sweetalert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    font-family: 'Lora', serif;
    background: #f5f0e6;
}

/* Dashboard Navbar */
.dashboard-navbar {
    background: #6b2000 !important;
    padding: 10px 0;
    font-family: 'Cinzel', serif;
}

.dashboard-navbar .navbar-brand {
    font-size: 26px;
    font-weight: bold;
    color: #f8e1b0 !important;
}

.dashboard-navbar .navbar-text {
    font-size: 16px;
    color: #f8e1b0;
}

.dashboard-navbar .btn-outline-light {
    border-color: #f8e1b0;
    color: #f8e1b0;
}

.dashboard-navbar .btn-outline-light:hover {
    background: #b8860b;
    border-color: #b8860b;
    color: #fff;
}

.dashboard-navbar .btn-outline-warning {
    border-color: #ffcc00;
    color: #ffcc00;
}

.dashboard-navbar .btn-outline-warning:hover {
    background: #ffcc00;
    color: #000;
}

.dashboard-navbar .nav-link {
    color: #f8e1b0 !important;
}

.dashboard-navbar .nav-link:hover {
    color: #ffd37f !important;
}

       
/* Container */
.container {
    margin-top: 30px;
}

h4 {
    font-family: 'Cinzel', serif;
    color: #6b2000;
    margin-bottom: 20px;
}

/* Table styling */
.table {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}
.table th, .table td {
    vertical-align: middle;
    text-align: center;
}
.table-primary {
    background: #b8860b !important;
    color: #fff;
}
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #fff8e1;
}
.table-bordered th, .table-bordered td {
    border: 1px solid #c9a36b;
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    h4 {
        font-size: 20px;
    }
    .table th, .table td {
        font-size: 14px;
        padding: 8px;
    }
    .navbar .navbar-brand {
        font-size: 20px;
    }
    .navbar .navbar-text {
        font-size: 14px;
    }
}


/* Horizontal scroll for table on very small screens */
.table-responsive {
    width: 100%;
    overflow-x: auto; 
    -webkit-overflow-scrolling: touch; /* smooth scroll on mobile */
    -ms-overflow-style: auto; /* for IE */
}

.table-responsive table {
    width: 100%;       /* table takes full width */
    min-width: 1200px; /* minimum width to fit all columns */
    table-layout: fixed; /* optional: keeps columns from shrinking too much */
}


.table-header-theme {
    background-color: #b8860b; /* golden brown */
    color: #fff;               /* white text */
}

.table tbody tr:nth-of-type(odd) {
    background-color: #fff8e1; /* light gold */
}

.table tbody tr:nth-of-type(even) {
    background-color: #fff5d6; /* slightly darker shade for contrast */
}

.table th, .table td {
    border: 1px solid #c9a36b;
    vertical-align: middle;
    text-align: center;
     overflow: hidden; /* prevents content overflow */
    text-overflow: ellipsis;
}
/* Actions column */
.table td.actions {
    display: flex;           /* flex container for buttons */
    justify-content: center; /* center horizontally */
    align-items: center;     /* center vertically */
    gap: 5px;                /* space between buttons */
    white-space: nowrap;     /* prevent wrapping */
    width: 150px;            /* fixed width for Actions column */
}

.table {
    min-width: 900px; /* adjust according to number of columns */
    width: auto; /* allow table to exceed container */
}
@media print {

    /* Hide navbar, buttons, actions column */
    nav,
    .btn,
    .actions,
    #logoutBtn {
        display: none !important;
    }

    /* Make table full width */
    .table-responsive {
        overflow: visible !important;
    }

    table {
        width: 100% !important;
        min-width: 100% !important;
        font-size: 12px;
    }

    body {
        background: #fff;
    }

    h3 {
        text-align: center;
        margin-bottom: 20px;
        color: #000;
    }
}


</style>
</head>
<body>

<nav class="navbar navbar-expand-lg dashboard-navbar">
  <div class="container-fluid">

    <!-- Brand -->
    <a class="navbar-brand" href="#">Shree Ganesh Admin</a>

    <!-- Toggler (for mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dbNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="dbNavbar">

      <!-- Website Links -->
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="findme.php">Find Me</a></li>
        <li class="nav-item"><a class="nav-link" href="yearly-comparison.php">Comparison</a></li>
        <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="expense_tracker.php">Expense Tracker</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
      </ul>

      <!-- Admin items -->
      <div class="d-flex align-items-center ms-3">
        <span class="navbar-text me-3">Hi, <?php echo $_SESSION['admin']; ?></span>

        <a href="deleted_customers.php" class="btn btn-outline-warning btn-sm me-2">
          Deleted Records
        </a>

        <button id="logoutBtn" class="btn btn-outline-light btn-sm">Logout</button>
      </div>

    </div>
  </div>
</nav>


<?php
$year = $_GET['year'] ?? '';
$city = $_GET['city'] ?? '';
$currentYear = date('Y');
$endYear = $currentYear + 100; // generate next 50 years
?>

<div class="container">
    <h3>Customer List</h3>
<form method="GET" class="mb-3 row g-2 align-items-center">
    <div class="col-12 col-sm-auto">
        <label for="yearSelect" class="form-label mb-0">Year:</label>
        <select id="yearSelect" name="year" class="form-select">
            <?php
            for ($y = $currentYear; $y <= $endYear; $y++) {
                $selected = ($year == $y) ? 'selected' : '';
                echo "<option value=\"$y\" $selected>$y</option>";
            }
            ?>
        </select>
    </div>
        <div class="col-12 col-sm-auto">
        <input type="text" name="city" 
               placeholder="Enter City Name"
               value="<?= htmlspecialchars($city) ?>"
               class="form-control">
    </div>


        <div class="col-12 col-sm-auto d-flex gap-2">
        <button type="submit" class="btn" style="background-color:#b8860b; color:#fff; border:1px solid #6b2000;">
            Search
        </button>

        <a id="download-link" 
           href="download_pdf.php?year=<?= urlencode($year) ?>&city=<?= urlencode($city) ?>"
           class="btn"
           style="background-color: #b8860b; color: #fff; border: 1px solid #6b2000;">
           Download PDF
        </a>
<button type="button"
    onclick="printTableOnly()"
    class="btn"
    style="background-color:#6b2000; color:#fff; border:1px solid #6b2000;">
    Print
</button>
    </div>
</form>

<div class="table-responsive" id="printArea">
    <table class="table table-bordered" style="width:95%; max-width:1200px;">
        <thead class="table-header-theme">
            <tr>
                <th>Sr.No</th>
                <th>Customer Name</th>
                <th>City</th>
                <th>Contact Number</th>
                <th>Model Name</th>
                <th>Price</th>
                <th>Customization</th>
                <th>Year</th>
                <th style="width:150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sn = 1; // Serial number for display
            while($row = $customers->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo $sn++; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['city']); ?></td>
                <td><?php echo htmlspecialchars($row['contact']); ?></td>
                <td><?php echo htmlspecialchars($row['model']); ?></td>
                <td><?php echo htmlspecialchars($row['price']); ?></td>
                <td><?php echo htmlspecialchars($row['custom']); ?></td>
                <td><?php echo $row['record_year']; ?></td>
                <td class="actions">
                    <a href="edit_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger deleteBtn" data-id="<?php echo $row['id']; ?>">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('logoutBtn').addEventListener('click', function(e) {
    e.preventDefault(); // prevent default action

    Swal.fire({
        title: 'Are you sure?',
        text: "You will be logged out!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b8860b',
        cancelButtonColor: '#6b2000',
        confirmButtonText: 'Yes, logout!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'logout.php';
        }
    })
});

// Delete functionality
document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the customer!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b8860b',
            cancelButtonColor: '#6b2000',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete_customer.php?id=' + id;
            }
        })
    });
});
// Show success/error SweetAlert after update
<?php
if(isset($_SESSION['update_success'])){
    echo "Swal.fire({ icon: 'success', title: 'Updated!', text: 'Customer details updated successfully!', confirmButtonColor: '#b8860b' });";
    unset($_SESSION['update_success']);
}

if(isset($_SESSION['update_error'])){
    $err = $_SESSION['update_error'];
    echo "Swal.fire({ icon: 'error', title: 'Error!', text: '$err', confirmButtonColor: '#b8860b' });";
    unset($_SESSION['update_error']);
}
?>
</script>

<script>
function updatePDFLink() {
    const year = document.getElementById('yearSelect').value;
    const city = document.querySelector('input[name="city"]').value;
    const link = document.getElementById('download-link');
    link.href = `download_pdf.php?year=${encodeURIComponent(year)}&city=${encodeURIComponent(city)}`;
}

// Update link on page load
updatePDFLink();

// Update link when inputs change
document.getElementById('yearSelect').addEventListener('change', updatePDFLink);
document.querySelector('input[name="city"]').addEventListener('input', updatePDFLink);
</script>

<script>
function printTable() {
    window.print();
}
</script>
<script>
function printTableOnly() {
    const printContents = document.getElementById("printArea").innerHTML;
    const originalContents = document.body.innerHTML;

    document.body.innerHTML = `
        <html>
        <head>
            <title>Print</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 12px;
                }
                th, td {
                    border: 1px solid #000;
                    padding: 6px;
                    text-align: center;
                    word-wrap: break-word;
                }
                th {
                    background: #eee;
                }
            </style>
        </head>
        <body>
            <h3 style="text-align:center;">Customer List</h3>
            ${printContents}
        </body>
        </html>
    `;

    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload();
}
</script>


<!-- Bootstrap JS (Required for Navbar Toggle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
