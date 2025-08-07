<?php 
include '../config/db.php';

if (isset($_POST['register'])) {
    $username = $_POST['uname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $pass = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "<script>showError('Email already exists');</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $username, $email, $pass);
    
    if ($stmt->execute()) {
        header("location:login.php");
    } else {
        echo "<script>showError('Registration error. Please try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../asset/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
      
    </style>
</head>
<body>
    <div class="container">
        <div class="form">
            <div id="errorMessage" class="error-message"></div>
            <form action="register.php" method="post" id="registerForm" onsubmit="return validateForm()">
                <h1>Register</h1>
                <div class="form-field">
                    <label for="uname">Username</label>
                    <input type="text" name="uname" id="uname" required>
                    <i class="fas fa-user"></i>
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="form-field">
    <label for="password">Password</label>
    <input type="password" name="password" id="password" required oninput="checkPasswordStrength(this.value)">
    <i class="fas fa-lock"></i>
    <i class="fas fa-eye" id="togglePassword" onclick="togglePassword()" style="cursor: pointer; position: absolute; top: 38px; right: 35px;"></i>

    <div class="password-strength">
        <div id="strengthMeter" class="strength-meter"></div>
    </div>
    <div id="passwordHint" class="password-hint">
        Password should be at least 8 characters long and contain a mix of letters, numbers, and special characters.
    </div>
</div>

                <div class="submitfield">
                    <input type="submit" name="register" value="Register">
                </div>
                <p>Have an account? <a href="login.php">Sign in</a></p>
            </form>
        </div>
    </div>

    <script>
        function showError(message) {
            const errorElement = document.getElementById('errorMessage');
            errorElement.textContent = message;
            errorElement.style.display = 'block';
            setTimeout(() => {
                errorElement.style.display = 'none';
            }, 5000);
        }

        function validateForm() {
            const username = document.getElementById('uname').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (username.length < 3) {
                showError('Username must be at least 3 characters long');
                return false;
            }

            if (!validateEmail(email)) {
                showError('Please enter a valid email address');
                return false;
            }

            if (password.length < 8) {
                showError('Password must be at least 8 characters long');
                return false;
            }

            return true;
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function checkPasswordStrength(password) {
            const strengthMeter = document.getElementById('strengthMeter');
            const passwordHint = document.getElementById('passwordHint');

            strengthMeter.style.width = '0%';
            strengthMeter.style.backgroundColor = '#eee';

            if (password.length === 0) {
                passwordHint.style.display = 'none';
                return;
            }

            passwordHint.style.display = 'block';

            let strength = 0;

            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            let width = 0;
            let color = '#e74c3c';

            if (strength <= 2) {
                width = 33;
                color = '#e74c3c';
            } else if (strength <= 4) {
                width = 66;
                color = '#f39c12';
            } else {
                width = 100;
                color = '#2ecc71';
            }

            strengthMeter.style.width = width + '%';
            strengthMeter.style.backgroundColor = color;
        }
    </script>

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
