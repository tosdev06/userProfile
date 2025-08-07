<?php
session_start();
require '../config/db.php';

$result = $conn->query("SELECT * FROM customer");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../asset/table.css">
</head>
<body>
    <div class="container">
        <header>
            <h2><i class="fas fa-users"></i> Customer Details</h2>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </header>
        
        <?php if($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Job Type</th>
                    <th>Features</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['types']); ?></td>
                    <td><?php echo htmlspecialchars($row['features']); ?></td>
                    <td class="<?php echo ($row['status'] == 'Done') ? 'status-complete' : 'status-pending'; ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-data">
            <i class="fas fa-user-slash" style="font-size: 50px; margin-bottom: 15px; color: #ddd;"></i>
            <h3>No Customer Data Found</h3>
            <p>There are currently no customers in the system.</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>