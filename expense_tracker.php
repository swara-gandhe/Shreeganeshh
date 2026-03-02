<?php
session_start();
include 'config.php';


// ---- Handle Form Submission ----
if(isset($_POST['add_expense'])){
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO expenses (category, amount, description, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $category, $amount, $desc, $date);
    $stmt->execute();
    $stmt->close();

    // Prevent resubmission on refresh
    header("Location: expense_tracker.php");
    exit();
}

if(isset($_POST['add_income'])){
    $customer = $_POST['customer_name'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO income (customer_name, amount, description, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $customer, $amount, $desc, $date);
    $stmt->execute();
    $stmt->close();

    // Prevent resubmission on refresh
    header("Location: expense_tracker.php");
    exit();
}

// Delete expense and renumber IDs
if(isset($_GET['delete_expense'])){
    $id = intval($_GET['delete_expense']);
    $conn->query("DELETE FROM expenses WHERE id = $id");

    // Reset IDs to be sequential
    $conn->query("SET @count = 0");
    $conn->query("UPDATE expenses SET id = @count:= @count + 1 ORDER BY id");

    // Reset AUTO_INCREMENT to the next available ID
    $conn->query("ALTER TABLE expenses AUTO_INCREMENT = 1");

    header("Location: expense_tracker.php");
    exit();
}


// Delete income and renumber IDs
if(isset($_GET['delete_income'])){
    $id = intval($_GET['delete_income']);
    $conn->query("DELETE FROM income WHERE id = $id");

    // Reset IDs to be sequential
    $conn->query("SET @count = 0");
    $conn->query("UPDATE income SET id = @count:= @count + 1 ORDER BY id");

    // Reset AUTO_INCREMENT
    $conn->query("ALTER TABLE income AUTO_INCREMENT = 1");

    header("Location: expense_tracker.php");
    exit();
}
// ---- Calculate Totals ----
$total_expense = floatval($conn->query("SELECT SUM(amount) as total FROM expenses")->fetch_assoc()['total'] ?? 0);
$total_income  = floatval($conn->query("SELECT SUM(amount) as total FROM income")->fetch_assoc()['total'] ?? 0);
$total_profit  = $total_income - $total_expense;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker - Shreeganesh</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Theme CSS -->
    <style>
        body {
            font-family: 'Lora', serif;
            background: #f5f0e6;
            margin:0;
            padding:0;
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
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
            border-top: 8px solid #b8860b;
            margin-bottom: 30px;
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
            width:100%;
            margin-bottom:15px;
        }

        .btn-royal {
            background: #6b2000;
            color: white;
            padding: 10px 30px;
            border-radius: 8px;
            border: none;
            font-family: 'Cinzel', serif;
            cursor:pointer;
            transition: 0.3s;
        }

        .btn-royal:hover {
            background: #b8860b;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #c9a36b;
            padding: 10px;
            text-align: left;
        }

        table th {
            background: #b8860b;
            color: #fff;
        }

        table tr:nth-child(even){
            background: #fff8ef;
        }

        table tr:hover{
            background: #f2e2c8;
        }

        /* Cards */
        .cards{
            display:flex;
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            flex:1;
            background:#fff;
            padding:20px;
            border-radius:15px;
            text-align:center;
            border-top:8px solid #b8860b;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .card h2{
            font-family: 'Cinzel', serif;
            color:#6b2000;
            margin-bottom:10px;
        }

        .card p{
            font-size:24px;
            font-weight:700;
            color:#6b2000;
        }
        .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch; /* smooth scrolling on mobile */
}

.table-responsive table {
    min-width: 600px; /* ensures table is scrollable if too wide */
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

<div class="container" style="padding:30px;">

    <h1 style="font-family: 'Cinzel', serif; color:#6b2000; margin-bottom:25px;">Expense Tracker</h1>

    <!-- Summary Cards -->
    <div class="cards">
        <div class="card">
            <h2>Total Income</h2>
            <p>₹<?php echo number_format($total_income,2); ?></p>
        </div>
        <div class="card">
            <h2>Total Expense</h2>
            <p>₹<?php echo number_format($total_expense,2); ?></p>
        </div>
        <div class="card">
            <h2>Total Profit</h2>
            <p>₹<?php echo number_format($total_profit,2); ?></p>
        </div>
    </div>

    <!-- Forms -->
    <div class="forms" style="display:flex; gap:30px; margin-bottom:30px;">
        <!-- Add Expense -->
        <div class="form-section" style="flex:1;">
            <h2>Add Expense</h2>
            <form method="post">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" placeholder="e.g., Raw Material" required>

                <label class="form-label">Amount</label>
                <input type="number" name="amount" class="form-control" step="0.01" placeholder="Amount" required>

                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Optional">

                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required>

                <button type="submit" name="add_expense" class="btn-royal">Add Expense</button>
            </form>
        </div>

        <!-- Add Income -->
        <div class="form-section" style="flex:1;">
            <h2>Add Income</h2>
            <form method="post">
                <label class="form-label">Customer Name</label>
                <input type="text" name="customer_name" class="form-control" placeholder="Customer Name" required>

                <label class="form-label">Amount</label>
                <input type="number" name="amount" class="form-control" step="0.01" placeholder="Amount" required>

                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Optional">

                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required>

                <button type="submit" name="add_income" class="btn-royal">Add Income</button>
            </form>
        </div>
    </div>

    <!-- Expense Table -->
    <div class="table-responsive">
        <h2>Expenses</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Category</th><th>Amount</th><th>Description</th><th>Date</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM expenses ORDER BY date DESC");
                while($row = $res->fetch_assoc()){
                    echo "<tr>
                            <td data-label='ID'>{$row['id']}</td>
                            <td data-label='Category'>{$row['category']}</td>
                            <td data-label='Amount'>₹".number_format($row['amount'],2)."</td>
                            <td data-label='Description'>{$row['description']}</td>
                            <td data-label='Date'>{$row['date']}</td>
                             <td>
                <a href='expense_tracker.php?delete_expense={$row['id']}' 
                   onclick='return confirm(\"Are you sure?\");' 
                   class='btn-royal' style='padding:5px 10px; font-size:14px;'>Delete</a>
            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>


    <!-- Income Table -->
    <div class="table-responsive">
        <h2>Income</h2>
        <div class="table-responsive"></div>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Customer</th><th>Amount</th><th>Description</th><th>Date</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM income ORDER BY date DESC");
                while($row = $res->fetch_assoc()){
                    echo "<tr>
                            <td data-label='ID'>{$row['id']}</td>
                            <td data-label='Customer'>{$row['customer_name']}</td>
                            <td data-label='Amount'>₹".number_format($row['amount'],2)."</td>
                            <td data-label='Description'>{$row['description']}</td>
                            <td data-label='Date'>{$row['date']}</td>
                            <td>
                <a href='expense_tracker.php?delete_income={$row['id']}' 
                   onclick='return confirm(\"Are you sure?\");' 
                   class='btn-royal' style='padding:5px 10px; font-size:14px;'>Delete</a>
            </td>
                          </tr>";
                }
                
                ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
