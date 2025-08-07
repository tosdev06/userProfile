<?php
require '../config/db.php';
session_start();
$user_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result(); 
$row = $result->fetch_assoc();



$job_types = $conn->query("SELECT * FROM job");

if(isset($_POST['updatecustomer'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $features = $_POST['features'];
    $type = $_POST['type'];
    
    $stmt = $conn->prepare("UPDATE customer SET name = ?, email = ?, phone = ?, features = ?, types = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $email, $phone, $features, $type, $id);
    
    if($stmt->execute()) {
        $success = "Customer updated successfully!";
    } else {
        $error = "Error updating customer: " . $conn->error;
    }
}

$customer_to_edit = null;
if(isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM customer WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer_to_edit = $result->fetch_assoc();
}

$customers = $conn->query("SELECT * FROM customer");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../asset/up.css">
</head>
<body>
    <div class="container">
        <?php require 'sidebar.php' ?>
        <div class="main-content">
            <header>
                <h1><i class="fas fa-users"></i> Update Customers</h1>
                
            </header>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2><?php echo isset($customer_to_edit) ? 'Edit Customer' : 'Add New Customer'; ?></h2>
                <form action="updatecus.php" method="post">
                    <?php if(isset($customer_to_edit)): ?>
                        <input type="hidden" name="id" value="<?php echo $customer_to_edit['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-field">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" required 
                               value="<?php echo isset($customer_to_edit) ? htmlspecialchars($customer_to_edit['name']) : ''; ?>"
                               placeholder="Enter customer's full name">
                    </div>
                    
                    <div class="form-field">
                        <label for="email">Email</label>
                        <input type="email" name="email" required 
                               value="<?php echo isset($customer_to_edit) ? htmlspecialchars($customer_to_edit['email']) : ''; ?>"
                               placeholder="Enter customer's email">
                    </div>
                    
                    <div class="form-field">
                        <label for="phone">Phone Number</label>
                        <input type="tel" name="phone" required 
                               value="<?php echo isset($customer_to_edit) ? htmlspecialchars($customer_to_edit['phone']) : ''; ?>"
                               placeholder="Enter customer's phone number">
                    </div>
                    
                    <div class="form-field">
                        <label for="features">Features/Notes</label>
                        <textarea name="features" placeholder="Enter any special features or notes about this customer"><?php 
                            echo isset($customer_to_edit) ? htmlspecialchars($customer_to_edit['features']) : ''; 
                        ?></textarea>
                    </div>
                    
                    <div class="form-field">
                        <label for="type">Job Type</label>
                        <select name="type" required>
                            <option value="">-- Select Job Type --</option>
                            <?php while($job = $job_types->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($job['types']); ?>" 
                                    <?php echo (isset($customer_to_edit) && $customer_to_edit['types'] == $job['types']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($job['types']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                   
                    <button type="submit" name="updatecustomer" class="submit-btn">
                        <i class="fas fa-save"></i> <?php echo isset($customer_to_edit) ? 'Update Customer' : 'Add Customer'; ?>
                    </button>
                    
                    <?php if(isset($customer_to_edit)): ?>
                        <a href="updatecus.php" class="action-btn" style="margin-left: 10px;">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <h2>Existing Customers</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Job Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($customer = $customers->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($customer['name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                        <td><?php echo htmlspecialchars($customer['types']); ?></td>
                        <td class="<?php echo ($customer['status'] == 'Done') ? 'status-complete' : 'status-pending'; ?>">
                            <?php echo htmlspecialchars($customer['status']); ?>
                        </td>
                        <td>
                            <a href="updatecus.php?edit=<?php echo $customer['id']; ?>" class="action-btn edit-btn">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>