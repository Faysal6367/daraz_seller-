<?php
session_start();
include 'config.php';
$message = "";

// Cookie চেক করা (যদি আগে থেকে 'remember me' সেট করা থাকে)
if(isset($_COOKIE['user_email'])) {
    $cookie_email = $_COOKIE['user_email'];
} else {
    $cookie_email = "";
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM sellers WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Session সেট করা
        $_SESSION['seller_id'] = $user['id'];
        $_SESSION['shop_name'] = $user['shop_name'];

        // Cookie সেট করা (যদি Remember Me চেক করা থাকে)
        if (isset($_POST['remember'])) {
            setcookie("user_email", $email, time() + (86400 * 30), "/"); // ৩০ দিনের জন্য
        } else {
            setcookie("user_email", "", time() - 3600, "/"); // কুকি ডিলিট করা
        }

        header("Location: dashboard.php");
    } else {
        $message = "<div class='alert alert-danger'>Invalid Email or Password!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daraz Seller Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f4; }
        .login-container { max-width: 400px; margin: 80px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .btn-daraz { background-color: #f85606; color: white; }
    </style>
</head>
<body>
    <div class="login-container">
        <h3 class="text-center mb-4" style="color: #f85606;">Daraz Seller Login</h3>
        <?php echo $message; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo $cookie_email; ?>" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="rem">
                <label class="form-check-label" for="rem">Remember Me</label>
            </div>
            <button type="submit" name="login" class="btn btn-daraz w-100">Login</button>
            <p class="mt-3 text-center">New seller? <a href="signup.php">Register now</a></p>
        </form>
    </div>
</body>
</html>