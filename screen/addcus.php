<?php
require '../config/db.php';
session_start();
$user_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result(); 
$row = $result->fetch_assoc();

$success = $error = '';
$jobTypes = $conn->query("SELECT * FROM job");

if(isset($_POST['addcus'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $features = trim($_POST['features']);
    $type = $_POST['type'];
    
    // Basic validation
    if(empty($name) || empty($email) || empty($phone) || empty($type)) {
        $error = "Please fill all required fields";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        $stmt = $conn->prepare("INSERT INTO customer (name, email, phone, features, types) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $features, $type);
        
        if($stmt->execute()){
            $success = "Customer added successfully!";
            // Clear form fields
            $_POST = array();
        } else {
            $error = "Error adding customer: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="../asset/add.css">
</head>
<body>
    <div class="container">
        <?php require 'sidebar.php' ?>
        <div class="main-content">
            <div class="form">
                <form action="addcus.php" method="post" id="customerForm">
                    <h1><i class="fas fa-user-plus"></i> Add New Customer</h1>
                    
                    <?php if(!empty($success)): ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-field">
                        <label for="name"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="name" required 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"
                               placeholder="Enter customer's full name">
                    </div>
                    
                    <div class="form-field">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="email" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                               placeholder="Enter customer's email">
                    </div>
                    
                    <div class="form-field">
                        <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                        <input type="tel" name="phone" required 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"
                               placeholder="Enter customer's phone number">
                    </div>
                    
                    <div class="form-field">
                        <label for="features"><i class="fas fa-info-circle"></i> Features/Notes</label>
                        <textarea name="features" placeholder="Enter any special features or notes about this customer"><?php 
                            echo isset($_POST['features']) ? htmlspecialchars($_POST['features']) : '' 
                        ?></textarea>
                    </div>
                    
                    <div class="form-field">
                        <label for="type"><i class="fas fa-briefcase"></i> Job Type</label>
                        <select name="type" id="type" required>
                            <option value="">-- Select Job Type --</option>
                            <?php while($job = $jobTypes->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($job['types']) ?>" 
                                    <?php echo (isset($_POST['type']) && $_POST['type'] == $job['types']) ? 'selected' : '' ?>>
                                    <?php echo htmlspecialchars($job['types']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="submitfield">
                        <input type="submit" name="addcus" value="Add Customer">
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-hide success/error messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>