<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Fetch deleted customers
$deleted_customers = $conn->query("SELECT * FROM deleted_customers ORDER BY deleted_at ASC");

// SweetAlert messages
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if(isset($_SESSION['update_success'])){
    $msg = $_SESSION['update_success'];
    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '$msg',
            confirmButtonColor: '#b8860b'
        });
    </script>";
    unset($_SESSION['update_success']);
}

if(isset($_SESSION['update_error'])){
    $msg = $_SESSION['update_error'];
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '$msg',
            confirmButtonColor: '#b8860b'
        });
    </script>";
    unset($_SESSION['update_error']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deleted Customers - Shree Ganesh</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { font-family: 'Lora', serif; background: #f5f0e6; padding: 15px; }
h3 { font-family: 'Cinzel', serif; color: #6b2000; margin-bottom: 20px; text-align: center; }
.table th, .table td { text-align: center; vertical-align: middle; }
.table-responsive { overflow-x: auto; }
.btn-restore { background-color: #28a745; color: #fff; }
.btn-restore:hover { background-color: #218838; }
.btn-perm-delete { background-color: #dc3545; color: #fff; }
.btn-perm-delete:hover { background-color: #c82333; }
</style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Deleted Records</h3>
        <a href="dashboard.php" class="btn btn-sm btn-secondary">Back to Dashboard</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead style="background:#b8860b; color:#6b2000;">
                <tr>
                    
                    <th>Name</th>
                    <th>City</th>
                    <th>Contact</th>
                    <th>Model</th>
                    <th>Price</th>
                    <th>Customization</th>
                    <th>Record_year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $deleted_customers->fetch_assoc()): ?>
                <tr>
                    
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['city']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><?php echo $row['model']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['custom']; ?></td>
                    <td><?php echo $row['record_year']; ?></td>
                    <td>
                        <button class="btn btn-sm btn-restore restoreBtn" data-id="<?php echo $row['id']; ?>">Restore</button>
                        <button class="btn btn-sm btn-perm-delete permDeleteBtn" data-id="<?php echo $row['id']; ?>">Delete Permanently</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Restore confirmation
document.querySelectorAll('.restoreBtn').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This customer record will be restored!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6b2000',
            confirmButtonText: 'Yes, restore it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to restore_customer.php
                window.location.href = 'restore_customer.php?id=' + id;
            }
        });
    });
});
</script>
<script>
// Permanent Delete confirmation
document.querySelectorAll('.permDeleteBtn').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This customer will be permanently deleted! This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6b2000',
            confirmButtonText: 'Yes, delete permanently!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to perm_delete_customer.php
                window.location.href = 'perm_delete_customer.php?id=' + id;
            }
        });
    });
});
</script>

</body>
</html>
