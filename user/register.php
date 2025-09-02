<?php
session_start();
error_reporting(0);
require_once('include/config.php');
$msg = "";

// User Registration
if(isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = md5(trim($_POST['password']));
    $role = 'user'; // Default role
    
    // Check if email already exists
    $check_email = $dbh->prepare("SELECT id FROM tblusers WHERE email = :email");
    $check_email->bindParam(':email', $email, PDO::PARAM_STR);
    $check_email->execute();
    
    if($check_email->rowCount() > 0) {
        $msg = "Email already registered!";
    } else {
        // Insert new user
        $sql = "INSERT INTO tblusers (name, email, mobile, password, role) 
                VALUES (:name, :email, :mobile, :password, :role)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':name', $name, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->bindParam(':role', $role, PDO::PARAM_STR);
        
        if($query->execute()) {
            $msg = "Registration successful! Please login.";
            // Auto-show login form after successful registration
            echo '<script>document.addEventListener("DOMContentLoaded", function() { showLoginForm(); });</script>';
        } else {
            $msg = "Registration failed. Please try again.";
        }
    }
}

// Login
if(isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = md5(trim($_POST['password']));
    
    if($email != "" && $password != "") {
        try {
            // Check admin table first, then users table with specific roles
            $query = "SELECT id, name, email, mobile, password, 'admin' as role FROM tbladmin 
                      WHERE email=:email AND password=:password
                      UNION
                      SELECT id, name, email, mobile, password, role FROM tblusers 
                      WHERE email=:email AND password=:password AND role IN ('user', 'mechanic')";
            $stmt = $dbh->prepare($query);
            $stmt->bindParam('email', $email, PDO::PARAM_STR);
            $stmt->bindValue('password', $password, PDO::PARAM_STR);
            $stmt->execute();
            $count = $stmt->rowCount();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($count == 1 && !empty($row)) {
                $_SESSION['userid'] = $row['id'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = $row['role'];
                
                // Redirect based on role
                switch($row['role']) {
                    case 'admin':
                        header("location: ../admin/dashboard.php");
                        break;
                    case 'mechanic':
                        header("location: ../mechanic/dashboard.php");
                        break;
                    default: // regular user
                        header("location: vehicles-list.php");
                }
                exit();
            } else {
                $msg = "Invalid username or password!";
            }
        } catch (PDOException $e) {
            $msg = "Error: ".$e->getMessage();
        }
    } else {
        $msg = "Both fields are required!";
    }
}
// Forgot Password
if(isset($_POST['reset'])) {
    $email = $_POST['femail'];
    $mobile = $_POST['fmobno'];
    $newpassword = md5($_POST['newpwd']);
    
    // Check in both admin and users tables
    $sql = "SELECT email FROM tbladmin WHERE email=:email AND mobile=:mobile
            UNION
            SELECT email FROM tblusers WHERE email=:email AND mobile=:mobile";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->execute();
    
    if($query->rowCount() > 0) {
        // Update password in both tables
        $update_admin = $dbh->prepare("UPDATE tbladmin SET password=:newpassword WHERE email=:email AND mobile=:mobile");
        $update_admin->bindParam(':email', $email, PDO::PARAM_STR);
        $update_admin->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $update_admin->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $update_admin->execute();
        
        $update_user = $dbh->prepare("UPDATE tblusers SET password=:newpassword WHERE email=:email AND mobile=:mobile");
        $update_user->bindParam(':email', $email, PDO::PARAM_STR);
        $update_user->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $update_user->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $update_user->execute();
        
        $msg = "Your password was successfully changed";
        // Auto-show login form after password reset
        echo '<script>document.addEventListener("DOMContentLoaded", function() { showLoginForm(); });</script>';
    } else {
        $msg = "Email or mobile number is invalid";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Record System - Authentication</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #e6e9ff;
            --text: #2b2d42;
            --text-light: #8d99ae;
            --background: #f8f9fa;
            --white: #ffffff;
            --border: #e9ecef;
            --success: #4cc9f0;
            --error: #f72585;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        .auth-container {
            display: flex;
            min-height: 100vh;
        }

        .auth-illustration {
            flex: 1;
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .illustration-content {
            max-width: 500px;
            z-index: 2;
        }

        .illustration-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }
 .auth-illustration {
        flex: 1;
        background: linear-gradient(rgba(155, 172, 255, 0.30), rgba(58, 12, 163, 0.85)), 
                    url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1583&q=80') no-repeat center center;
        background-size: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }
        .illustration-content p {
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .auth-form-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            background-color: #d1d1d1;
        }

        .auth-form {
            background: var(--white);
            padding: 3rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 500px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: var(--transition);
            opacity: 1;
            visibility: visible;
        }

        .auth-form.hidden {
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, -40%);
        }

        .auth-form-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .auth-form-header h2 {
            font-size: 1.8rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .auth-form-header p {
            color: var(--text-light);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
        }

        .input-group {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            width: 100%;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: #3a56e8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--white);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-secondary:hover {
            background-color: var(--primary-light);
        }

        .auth-footer {
            margin-top: 1.5rem;
            text-align: center;
            color: var(--text-light);
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 1rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .alert-danger {
            background-color: #fde8e8;
            color: var(--error);
            border-left: 4px solid var(--error);
        }

        .alert-success {
            background-color: #e6f7ff;
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .password-toggle {
            cursor: pointer;
        }

        .form-switch {
            text-align: center;
            margin-top: 1rem;
        }

        .form-switch a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }

        .form-switch a:hover {
            text-decoration: underline;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }

            .auth-illustration {
                padding: 2rem 1rem;
                text-align: center;
            }

            .auth-form {
                padding: 2rem;
                position: relative;
                top: auto;
                left: auto;
                transform: none;
                margin: 2rem auto;
            }

            .auth-form.hidden {
                display: none;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-form {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-illustration">
            <div class="illustration-content">
                <h1>Vehicle Record System</h1>
                <p>Manage your vehicle records efficiently with our comprehensive tracking system. Login or register to get started.</p>
                <div style="background: rgba(255,255,255,0.1); padding: 1.5rem; border-radius: var(--radius);">
                    <h3 style="margin-bottom: 1rem;">Key Features</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Track maintenance schedules</li>
                        <li style="margin-bottom: 0.5rem;"><i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Monitor vehicle documents</li>
                        <li style="margin-bottom: 0.5rem;"><i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Receive important alerts</li>
                        <li><i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Access from anywhere</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="auth-form-container">
            <!-- Login Form -->
           <form id="login-form" class="auth-form <?php echo (isset($_POST['submit']) || (!isset($_POST['register']) && !isset($_POST['reset']))) ? '' : 'hidden'; ?>" method="post">

                <div class="auth-form-header">
                    <h2>Welcome Back</h2>
                    <p>Sign in to access your vehicle records</p>
                </div>

               <?php if($msg && (isset($_POST['submit']) || (!isset($_POST['register']) && !isset($_POST['reset'])))) { ?>

                    <div class="alert <?php echo (strpos($msg, 'success') !== false || strpos($msg, 'changed') !== false) ? 'alert-success' : 'alert-danger'; ?>">

                        <?php echo htmlentities($msg); ?>
                    </div>
                <?php } ?>

                <div class="form-group">
                    <label for="login-email">Email Address</label>
                    <div class="input-group">
                        <input type="email" class="form-control" id="login-email" name="email" placeholder="your@email.com" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="login-password">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="login-password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-eye password-toggle input-icon" onclick="togglePassword('login-password', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt" style="margin-right: 0.5rem;"></i> Sign In
                    </button>
                </div>

                <div class="form-switch">
                    <a href="#" onclick="showForgotPassword()">Forgot password?</a> | 
                    <a href="#" onclick="showRegisterForm()">Create an account</a>
                </div>

                <div class="auth-footer">
                    <a href="../index.php"><i class="fas fa-home" style="margin-right: 0.5rem;"></i> Back to Home</a>
                </div>
            </form>

            <!-- Registration Form -->
            <form id="register-form" class="auth-form <?php echo isset($_POST['register']) ? '' : 'hidden'; ?>" method="post">
                <div class="auth-form-header">
                    <h2>Create Your Account</h2>
                    <p>Join thousands of vehicle owners managing their records efficiently</p>
                </div>

                <?php if($msg && isset($_POST['register'])) { ?>
                    <div class="alert <?php echo strpos($msg, 'successful') !== false ? 'alert-success' : 'alert-danger'; ?>">
                        <?php echo htmlentities($msg); ?>
                    </div>
                <?php } ?>

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-group">
                        <input type="email" class="form-control" id="email" name="email" placeholder="your@email.com" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="mobile">Mobile Number</label>
                    <div class="input-group">
                        <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="+1 234 567 890" required>
                        <i class="fas fa-phone input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-eye password-toggle input-icon" onclick="togglePassword('password', this)"></i>
                    </div>
                    <small style="display: block; margin-top: 0.5rem; color: var(--text-light);">
                        <i class="fas fa-info-circle"></i> Use 8 or more characters with a mix of letters, numbers & symbols
                    </small>
                </div>

                <div class="form-group">
                    <button type="submit" name="register" class="btn btn-primary">
                        <i class="fas fa-user-plus" style="margin-right: 0.5rem;"></i> Create Account
                    </button>
                </div>

                <div class="form-switch">
                    Already have an account? <a href="#" onclick="showLoginForm()">Sign in</a>
                </div>
            </form>

            <!-- Forgot Password Form -->
            <form id="forgot-form" class="auth-form <?php echo isset($_POST['reset']) ? '' : 'hidden'; ?>" method="post">
                <div class="auth-form-header">
                    <h2>Reset Your Password</h2>
                    <p>Enter your details to reset your password</p>
                </div>

                <?php if($msg && isset($_POST['reset'])) { ?>
                    <div class="alert <?php echo strpos($msg, 'successfully') !== false ? 'alert-success' : 'alert-danger'; ?>">
                        <?php echo htmlentities($msg); ?>
                    </div>
                <?php } ?>

                <div class="form-group">
                    <label for="femail">Email Address</label>
                    <div class="input-group">
                        <input type="email" class="form-control" id="femail" name="femail" placeholder="your@email.com" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="fmobno">Mobile Number</label>
                    <div class="input-group">
                        <input type="tel" class="form-control" id="fmobno" name="fmobno" placeholder="+1 234 567 890" required>
                        <i class="fas fa-phone input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="newpwd">New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="newpwd" name="newpwd" placeholder="••••••••" required>
                        <i class="fas fa-eye password-toggle input-icon" onclick="togglePassword('newpwd', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" name="reset" class="btn btn-primary">
                        <i class="fas fa-key" style="margin-right: 0.5rem;"></i> Reset Password
                    </button>
                </div>

                <div class="form-switch">
                    Remember your password? <a href="#" onclick="showLoginForm()">Sign in</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId, icon) {
            const passwordField = document.getElementById(fieldId);
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Show login form
        function showLoginForm() {
            document.getElementById('login-form').classList.remove('hidden');
            document.getElementById('register-form').classList.add('hidden');
            document.getElementById('forgot-form').classList.add('hidden');
        }

        // Show registration form
        function showRegisterForm() {
            document.getElementById('login-form').classList.add('hidden');
            document.getElementById('register-form').classList.remove('hidden');
            document.getElementById('forgot-form').classList.add('hidden');
        }

        // Show forgot password form
        function showForgotPassword() {
            document.getElementById('login-form').classList.add('hidden');
            document.getElementById('register-form').classList.add('hidden');
            document.getElementById('forgot-form').classList.remove('hidden');
        }

        // Add input validation
        document.getElementById('register-form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            if (password.length < 8) {
                alert('Password must be at least 8 characters long');
                e.preventDefault();
            }
        });

        // Auto-show appropriate form based on PHP logic
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(isset($_POST['register'])): ?>
                showRegisterForm();
            <?php elseif(isset($_POST['reset'])): ?>
                showForgotPassword();
            <?php endif; ?>
        });
    </script>
</body>
</html>