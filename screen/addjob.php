<?php
require '../config/db.php';
session_start();
$user_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result(); 
$row = $result->fetch_assoc();

if(isset($_POST['addjob'])){
    $type = $_POST['type'];
    $describ = $_POST['describ'];
    
    $stmt = $conn->prepare("SELECT * FROM job WHERE types LIKE ?");
    $stmt->bind_param("s", $type);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0){
        $error = "Job type already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO job (types, describ) VALUES (?,?)");
        $stmt->bind_param("ss", $type, $describ);
        
        if($stmt->execute()){
            $success = "Job added successfully!";
            header("refresh:2; url=addjob.php");
        } else {
            $error = "Error adding job";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../asset/add.css">
</head>
<body>
    <div class="container">
        <?php require 'sidebar.php' ?>
        <div class="main-content">
            <div class="form">
                <form action="addjob.php" method="post">
                    <h1><i class="fas fa-briefcase"></i> Add New Job</h1>
                    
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
                    
                    <div class="form-field">
                        <label for="type"><i class="fas fa-tag"></i> Type of Job</label>
                        <input type="text" name="type" required placeholder="Enter job type (e.g., Web design, CCTV installation )">
                    </div>
                    
                    <div class="form-field">
                        <label for="describ"><i class="fas fa-align-left"></i> Job Description</label>
                        <textarea name="describ" required placeholder="Provide detailed description of the job"></textarea>
                    </div>
                    
                    <div class="submitfield">
                        <input type="submit" name="addjob" value="Add Job">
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