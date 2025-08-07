<?php

require '../config/db.php';
session_start();
$user_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result(); 
$row = $result->fetch_assoc();



$result = $conn->query("SELECT * FROM customer WHERE status ='Not Done'");

if(isset($_POST['donejob'])){
    $id = $_POST['job_id'];
    $stmt = $conn->prepare("UPDATE customer SET status = 'Done' WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $success = "Job marked as completed successfully!";
        header("refresh:2; url=updatecusjob.php");
    } else {
        $error = "Error updating job status";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer Job</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../asset/upd.css">
</head>
<body>
    <div class="container">
        <?php require 'sidebar.php' ?>
        <div class="main-content">
            <header>
                <h1><i class="fas fa-tasks"></i> Update Customer Jobs</h1>
               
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
            
            <?php if($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Job Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['types']); ?></td>
                        <td class="status-pending"><?php echo htmlspecialchars($row['status']); ?></td>
                        <td>
                            <form action="updatecusjob.php" method="post" class="action-form">
                                <input type="hidden" value="<?php echo $row['id']; ?>" name="job_id">
                                <button type="submit" name="donejob" class="action-btn">
                                    <i class="fas fa-check"></i> Mark as Done
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">
                <i class="fas fa-check-circle"></i>
                <h3>No Pending Jobs</h3>
                <p>All customer jobs are currently completed.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Auto-hide alerts after 5 seconds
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