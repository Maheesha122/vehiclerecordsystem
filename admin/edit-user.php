<?php
session_start();
error_reporting(0);
require_once('include/config.php');

// Check if user is logged in and has permission
if(!isset($_SESSION['userid']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$uid = $_GET['uid'] ?? 0;

if(isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    // Validate inputs
    if(empty($name) || empty($email)) {
        $errorMsg = "Name and Email are required fields";
    } else {
        try {
            $sql = "UPDATE tblusers SET name = :name, email = :email, mobile = :mobile WHERE id = :uid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':name', $name, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
            $query->bindParam(':uid', $uid, PDO::PARAM_INT);
            
            if($query->execute()) {
                $successMsg = "User updated successfully!";
            } else {
                $errorMsg = "Failed to update user. Please try again.";
            }
        } catch (PDOException $e) {
            $errorMsg = "Database error: " . $e->getMessage();
        }
    }
}

// Get user data for editing
try {
    $sql = "SELECT * FROM tblusers WHERE id = :uid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':uid', $uid, PDO::PARAM_INT);
    $query->execute();
    $user = $query->fetch(PDO::PARAM_STR);
    
    if(!$user) {
        header("Location: users-list.php");
        exit();
    }
} catch (PDOException $e) {
    $errorMsg = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Vehicle Record System">
    <title>Vehicle Record System || Edit User</title>
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="app sidebar-mini">
    <!-- Navbar-->
    <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    
    <main class="app-content">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="tile">
                    <h3 class="tile-title text-center">Edit User</h3>
                    <hr>
                    
                    <!-- Display messages -->
                    <?php if(isset($successMsg)): ?>
                        <div class="alert alert-success"><?php echo $successMsg; ?></div>
                    <?php endif; ?>
                    <?php if(isset($errorMsg)): ?>
                        <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
                    <?php endif; ?>
                    
                    <div class="tile-body">
                        <form method="post">
                            <div class="form-group">
                                <label class="control-label">Name</label>
                                <input class="form-control" name="name" type="text" placeholder="Enter Name" 
                                       value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label">Email</label>
                                <input class="form-control" name="email" type="email" placeholder="Enter Email" 
                                       value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label">Mobile</label>
                                <input class="form-control" name="mobile" type="text" placeholder="Enter Phone" 
                                       value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group text-center">
                                <input type="submit" name="submit" class="btn btn-primary" value="Update User">
                                <a href="users-list.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Essential javascripts -->
    <script src="../js/jquery-3.6.0.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="../js/plugins/pace.min.js"></script>
    
    <script>
        // Client-side validation
        $(document).ready(function() {
            $('form').submit(function() {
                let valid = true;
                
                // Validate name
                if($('#name').val().trim() === '') {
                    alert('Name is required');
                    valid = false;
                }
                
                // Validate email
                const email = $('#email').val().trim();
                if(email === '') {
                    alert('Email is required');
                    valid = false;
                } else if(!isValidEmail(email)) {
                    alert('Please enter a valid email address');
                    valid = false;
                }
                
                return valid;
            });
            
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
        });
    </script>
</body>
</html>