<?php 
session_start();
include '../config/db.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    

   $stmt=$conn->prepare("SELECT *FROM users WHERE email = ?");
   $stmt->bind_param("s", $email);
   $stmt->execute();
   $result=$stmt->get_result();
   if($result->num_rows >0){
    $row =$result->fetch_assoc();
    if(password_verify($pass,$row['password'])){
        $_SESSION['id']=$row['id'];
        header("location:../screen");
    }else{
        echo "invalid password";
    }
   }else{
    echo "invalid password or email";
   }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../asset/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
</head>
<body>
    <div class="container">
        
        <div class="form">
            <form action="" method="post">
            <h1>Login</h1>
                <div class="form-field">
                    <label for="email"> Email</label>
                    <input type="email" name="email" required>   
                    <i class="fas fa-envelope"></i>
                    
                </div>
                <div class="form-field">
    <label for="password">Password</label>
    <input type="password" name="password" id="password" required oninput="checkPasswordStrength(this.value)">
    <i class="fas fa-lock"></i>
    <i class="fas fa-eye" id="togglePassword" onclick="togglePassword()" style="cursor: pointer; position: absolute; top: 38px; right: 35px;"></i>
</div>
                <div class="submitfield">
                    
                    <input type="submit" name="login" value ="Login">
                </div>
                <div class="rem">
                    <input type="checkbox" id="rem"> Remember me
                </div>
                <p>don't have an account? <a href="register.php">Signup</a></p>
                <p><a href="../index.php">home</a></p>
            </form>
        </div>
    </div>
    <script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const toggleIcon = document.getElementById("togglePassword");
        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";
        toggleIcon.classList.toggle("fa-eye");
        toggleIcon.classList.toggle("fa-eye-slash");
    }
</script>
</body>
</html>