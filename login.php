<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        $success = "Welcome, Admin!";
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Shree Ganesh</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Lora:wght@400;500&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    font-family: 'Lora', serif;
    background: url('https://i.pinimg.com/736x/3b/16/c9/3b16c9494953240add387416bc148a5b.jpg') no-repeat center center fixed;
    background-size: cover;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-card {
    background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0,0,0,0.2);
    border-top: 8px solid #b8860b;
    max-width: 400px;
    width: 100%;
    text-align: center;
}

.login-card h2 {
    font-family: 'Cinzel', serif;
    color: #6b2000;
    font-weight: 700;
    margin-bottom: 25px;
}

.login-card img {
    width: 100px;
    margin-bottom: 20px;
    border-radius: 50%;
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
    width: 100%;
    transition: 0.3s;
}

.btn-royal:hover {
    background: #b8860b;
}
</style>
</head>

<body>
<div class="login-card">
    <img src="https://i.pinimg.com/736x/d7/cb/2f/d7cb2fd6de707a065f6af0ec54a8c5ba.jpg" alt="Ganpati Bappa">
    <h2>Admin Login</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn-royal">Login</button>
    </form>
</div>

<?php if(isset($error)) { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: '<?php echo $error; ?>',
    confirmButtonColor: '#6b2000'
});
</script>
<?php } ?>

<?php if(isset($success)) { ?>
<script>
Swal.fire({
    icon: 'success',
    title: '<?php echo $success; ?>',
    showConfirmButton: true,
    confirmButtonColor: '#6b2000',
    allowOutsideClick: false
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'dashboard.php';
    }
});
</script>
<?php } ?>

</body>
</html>
