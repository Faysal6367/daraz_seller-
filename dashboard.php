<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz Seller Center | Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #f4f6f9; overflow-x: hidden; }
        
        /* Sidebar Styling */
        #sidebar {
            width: 250px;
            height: 100vh;
            background: #212529;
            color: #fff;
            position: fixed;
            transition: all 0.3s;
        }
        #sidebar .logo {
            padding: 20px;
            background: #f85606;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
        }
        #sidebar ul { list-style: none; padding: 0; margin-top: 20px; }
        #sidebar ul li { padding: 12px 25px; border-bottom: 1px solid #2c3136; transition: 0.2s; cursor: pointer; }
        #sidebar ul li:hover { background: #343a40; color: #f85606; }
        #sidebar ul li i { margin-right: 10px; width: 20px; }
        #sidebar ul li.active { border-left: 4px solid #f85606; background: #343a40; }

        /* Main Content area */
        #content {
            margin-left: 250px;
            width: calc(100% - 250px);
            transition: all 0.3s;
        }
        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border-bottom: 4px solid #f85606;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            font-size: 30px;
            color: #f85606;
            opacity: 0.8;
        }
        
        .daraz-orange { color: #f85606; }
        .btn-logout { background: #f85606; color: #fff; border: none; padding: 5px 15px; border-radius: 5px; }
        .btn-logout:hover { background: #d44a05; color: #fff; }

        @media (max-width: 768px) {
            #sidebar { margin-left: -250px; }
            #content { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div id="sidebar">
        <div class="logo">Daraz Seller</div>
        <ul>
            <li class="active"><i class="fas fa-home"></i> Dashboard</li>
            <li><i class="fas fa-box"></i> Products</li>
            <li><i class="fas fa-shopping-cart"></i> Orders</li>
            <li><i class="fas fa-wallet"></i> Finance</li>
            <li><i class="fas fa-chart-line"></i> Analytics</li>
            <li><i class="fas fa-cog"></i> Settings</li>
        </ul>
    </div>

    <!-- Main Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <h5 class="mb-0">Welcome, <span class="daraz-orange"><?php echo $_SESSION['shop_name']; ?></span></h5>
            <div class="d-flex align-items-center">
                <span class="me-3 small text-muted"><i class="fas fa-circle text-success"></i> <?php echo (isset($_COOKIE['user_email'])) ? "Stayed Logged in" : "Session Active"; ?></span>
                <a href="logout.php" class="btn-logout text-decoration-none">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <!-- Summary row -->
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="stat-card d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Total Sales</h6>
                            <h3>৳ 0.00</h3>
                        </div>
                        <i class="fas fa-hand-holding-usd stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Pending Orders</h6>
                            <h3>0</h3>
                        </div>
                        <i class="fas fa-clock stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Live Products</h6>
                            <h3>12</h3>
                        </div>
                        <i class="fas fa-check-circle stat-icon"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted">Rating</h6>
                            <h3>4.8/5</h3>
                        </div>
                        <i class="fas fa-star stat-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Dashboard Message area -->
            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm p-4">
                        <h4>Store Overview</h4>
                        <p class="text-muted">Your shop "<b><?php echo $_SESSION['shop_name']; ?></b>" is currently healthy. Keep uploading products to increase sales.</p>
                        <div class="alert alert-info mt-3" style="border-left: 5px solid #0dcaf0;">
                            <i class="fas fa-info-circle me-2"></i> 
                            <?php if(isset($_COOKIE['user_email'])): ?>
                                <strong>System Note:</strong> Persistent login cookie is enabled for this browser.
                            <?php else: ?>
                                <strong>System Note:</strong> You are using a temporary session.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h5>Latest News</h5>
                        <hr>
                        <p class="small text-muted mb-2">● Daraz Campaign starts tomorrow!</p>
                        <p class="small text-muted mb-2">● New seller policy updated Jan 2024.</p>
                        <p class="small text-muted">● Fast delivery bonus announced.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FontAwesome for Icons -->
    <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
</body>
</html>