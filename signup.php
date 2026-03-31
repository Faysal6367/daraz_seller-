<?php
include 'config.php';
$message = "";

if (isset($_POST['signup'])) {
    $shop_name = $_POST['shop_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO sellers (shop_name, email, password) VALUES ('$shop_name', '$email', '$password')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Registration Successful! <a href='login.php'>Login here</a></div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: Email already exists!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daraz Seller Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f4; }
        .signup-container { max-width: 400px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .btn-daraz { background-color: #f85606; color: white; }
        .btn-daraz:hover { background-color: #d44a05; color: white; }
    </style>
</head>
<body>
    <div class="signup-container">
        <h3 class="text-center mb-4" style="color: #f85606;">Daraz Seller Signup</h3>
        <?php echo $message; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Shop Name</label>
                <input type="text" name="shop_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="signup" class="btn btn-daraz w-100">Sign Up</button>
            <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</body>
</html>