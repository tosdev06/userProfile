<?php
require '../config/db.php';
session_start();
$user_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result(); 
$row = $result->fetch_assoc();


$jobs = $conn->query("SELECT * FROM job");

if(isset($_POST['updatejob'])) {
    $id = $_POST['id'];
    $type = $_POST['type'];
    $describ = $_POST['describ'];
    
    $stmt = $conn->prepare("UPDATE job SET types = ?, describ = ? WHERE id = ?");
    $stmt->bind_param("ssi", $type, $describ, $id);
    
    if($stmt->execute()) {
        $success = "Job updated successfully!";
    } else {
        $error = "Error updating job: " . $conn->error;
    }
}

// Fetch job to edit if ID is provided
$job_to_edit = null;
if(isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM job WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job_to_edit = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../asset/up.css">
</head>
<body>
    <div class="container">
       
<?php include 'sidebar.php' ?>
        <div class="main-content">
            <header>
                <h1><i class="fas fa-briefcase"></i> Update Jobs</h1>
                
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
                <h2><?php echo isset($job_to_edit) ? 'Edit Job' : 'Add New Job'; ?></h2>
                <form action="updatejob.php" method="post">
                    <?php if(isset($job_to_edit)): ?>
                        <input type="hidden" name="id" value="<?php echo $job_to_edit['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-field">
                        <label for="type">Job Type</label>
                        <input type="text" name="type" required 
                               value="<?php echo isset($job_to_edit) ? htmlspecialchars($job_to_edit['types']) : ''; ?>"
                               placeholder="Enter job type">
                    </div>
                    
                    <div class="form-field">
                        <label for="describ">Description</label>
                        <textarea name="describ" required placeholder="Enter job description"><?php 
                            echo isset($job_to_edit) ? htmlspecialchars($job_to_edit['describ']) : ''; 
                        ?></textarea>
                    </div>
                    
                    <button type="submit" name="updatejob" class="submit-btn">
                        <i class="fas fa-save"></i> <?php echo isset($job_to_edit) ? 'Update Job' : 'Add Job'; ?>
                    </button>
                    
                    <?php if(isset($job_to_edit)): ?>
                        <a href="updatejob.php" class="action-btn" style="margin-left: 10px;">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <h2>Existing Jobs</h2>
            <table>
                <thead>
                    <tr>
                        <th>Job Type</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($job = $jobs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($job['types']); ?></td>
                        <td><?php echo htmlspecialchars($job['describ']); ?></td>
                        <td>
                            <a href="updatejob.php?edit=<?php echo $job['id']; ?>" class="action-btn edit-btn">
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