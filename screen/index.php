<?php
require '../config/db.php';
session_start();
$user_id = $_SESSION['id'];


$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result(); 
$row = $result->fetch_assoc();

$total_customer = $conn->query("SELECT COUNT(*) AS total FROM customer")->fetch_assoc()['total'];
$total_pending = $conn->query("SELECT COUNT(*) AS total FROM customer WHERE status ='Not Done'")->fetch_assoc()['total'];
$total_done = $conn->query("SELECT COUNT(*) AS total FROM customer WHERE status ='Done'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    </style>
    <link rel="stylesheet" href="../asset/home.css">
</head>
<body>
    <div class="container">
        <?php require 'sidebar.php' ?>
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard Overview</h1>
            </div>
            <div class="cards">
                <a href="customer.php">
                    <div class="card">
                        <div class="users-card">
                            <i class="fas fa-users"></i>
                            <span>Total Customers</span>
                            <span><?php echo $total_customer; ?></span>
                        </div>
                    </div>
                </a>

                <a href="cjobcom.php">
                    <div class="card">
                        <div class="complete">
                            <i class="fas fa-check-circle"></i>
                            <span>Completed Jobs</span>
                            <span><?php echo $total_done; ?></span>
                        </div> 
                    </div>
                </a>

                <a href="cjobpen.php">
                    <div class="card">
                        <div class="pending-card">
                            <i class="fas fa-clock"></i>
                            <span>Pending Jobs</span>
                            <span><?php echo $total_pending; ?></span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>