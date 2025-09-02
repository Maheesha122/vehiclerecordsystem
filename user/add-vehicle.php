<?php
session_start();
error_reporting(0);
require_once('include/config.php');

if(isset($_POST['submit'])){
    $brandid = $_POST['brandid'];
    $vehiclename = $_POST['vehiclename'];
    $modelnumber = $_POST['modelnumber'];
    $regnumber = $_POST['regnumber'];
    $vehicletype = $_POST['vehicletype'];
    $vehiclesubtype = $_POST['vehiclesubtype'];
    $varient = $_POST['varient'];
    $transmission = $_POST['transmission'];
    $chasisnum = $_POST['chasisnum'];
    $enginenumber = $_POST['enginenumber'];
    $description = $_POST['description'];
    
    // New fields for predictive maintenance
    $current_mileage = $_POST['current_mileage'];
    $manufacture_date = $_POST['manufacture_date'];
    $last_service_date = $_POST['last_service_date'];
    $last_service_mileage = $_POST['last_service_mileage'];
    $service_interval_miles = $_POST['service_interval_miles'];
    $service_interval_months = $_POST['service_interval_months'];
    $insurance_expiry = $_POST['insurance_expiry'];
    $registration_expiry = $_POST['registration_expiry'];

    // Image upload handling
    $vehicle_image = '';
if(isset($_FILES['vehicle_image']) && $_FILES['vehicle_image']['error'] === UPLOAD_ERR_OK) {
    $target_dir = "uploads/vehicle_images/";
    
    // Create directory if it doesn't exist
    if(!is_dir($target_dir)) {
        if(!mkdir($target_dir, 0755, true)) {
            echo "<script>alert('Failed to create upload directory.');</script>";
            exit;
        }
    }
        
    $check = getimagesize($_FILES['vehicle_image']['tmp_name']);
    if($check === false) {
        echo "<script>alert('File is not an image.');</script>";
    } else {
        $file_extension = strtolower(pathinfo($_FILES['vehicle_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if(!in_array($file_extension, $allowed_extensions)) {
            echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');</script>";
        } elseif($_FILES['vehicle_image']['size'] > 5000000) {
            echo "<script>alert('Sorry, your file is too large. Maximum 5MB allowed.');</script>";
        } else {
            $file_name = "vehicle_" . time() . "_" . uniqid() . "." . $file_extension;
            $target_file = $target_dir . $file_name;
            
            if(move_uploaded_file($_FILES['vehicle_image']['tmp_name'], $target_file)) {
                $vehicle_image = $target_file;
            } else {
                // Get specific upload error
                $upload_errors = array(
                    UPLOAD_ERR_INI_SIZE => 'File is too big',
                    UPLOAD_ERR_FORM_SIZE => 'File is too big',
                    UPLOAD_ERR_PARTIAL => 'File upload incomplete',
                    UPLOAD_ERR_NO_FILE => 'No file selected',
                    UPLOAD_ERR_NO_TMP_DIR => 'No temporary directory',
                    UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                );
                $error_code = $_FILES['vehicle_image']['error'];
                $error_message = isset($upload_errors[$error_code]) ? $upload_errors[$error_code] : 'Unknown error';
                echo "<script>alert('Sorry, there was an error uploading your file: ".addslashes($error_message)."');</script>";
            }
        }
    }
} else {
    // Show specific error if file upload failed
    if(isset($_FILES['vehicle_image'])) {
        $error_code = $_FILES['vehicle_image']['error'];
        if($error_code !== UPLOAD_ERR_NO_FILE) {
            $upload_errors = array(
                UPLOAD_ERR_INI_SIZE => 'File is too big',
                UPLOAD_ERR_FORM_SIZE => 'File is too big',
                UPLOAD_ERR_PARTIAL => 'File upload incomplete',
                UPLOAD_ERR_NO_TMP_DIR => 'No temporary directory',
                UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
                UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
            );
            $error_message = isset($upload_errors[$error_code]) ? $upload_errors[$error_code] : 'Unknown error';
            echo "<script>alert('File upload error: ".addslashes($error_message)."');</script>";
        }
    }
}

    $ret = "SELECT ChasisNumber, EngineNumber FROM tblvehicle WHERE ChasisNumber=:chasisnum || EngineNumber=:enginenumber";
    $query = $dbh->prepare($ret);
    $query->bindParam(':chasisnum', $chasisnum, PDO::PARAM_STR);
    $query->bindParam(':enginenumber', $enginenumber, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    if($query->rowCount() == 0) {
        // Insert vehicle basic info
        $userid = $_SESSION['userid']; // Get logged-in user's ID
        $sql = "INSERT INTO tblvehicle(BrandID, VehicleName, ModelNum, RegNum, VehicleType, VehcleSubtype, Varient, Transmission, ChasisNumber, EngineNumber, Description, current_mileage, manufacture_date, last_service_date, last_service_mileage, service_interval_miles, service_interval_months, insurance_expiry, registration_expiry, user_id, vehicle_image) 
                VALUES(:brandid, :vehiclename, :modelnumber, :regnumber, :vehicletype, :vehiclesubtype, :varient, :transmission, :chasisnum, :enginenumber, :description, :current_mileage, :manufacture_date, :last_service_date, :last_service_mileage, :service_interval_miles, :service_interval_months, :insurance_expiry, :registration_expiry, :userid, :vehicle_image)";

        $query = $dbh->prepare($sql);
        $query->bindParam(':brandid', $brandid, PDO::PARAM_STR);
        $query->bindParam(':vehiclename', $vehiclename, PDO::PARAM_STR);
        $query->bindParam(':modelnumber', $modelnumber, PDO::PARAM_STR);
        $query->bindParam(':regnumber', $regnumber, PDO::PARAM_STR);
        $query->bindParam(':vehicletype', $vehicletype, PDO::PARAM_STR);
        $query->bindParam(':vehiclesubtype', $vehiclesubtype, PDO::PARAM_STR);
        $query->bindParam(':varient', $varient, PDO::PARAM_STR);
        $query->bindParam(':transmission', $transmission, PDO::PARAM_STR);
        $query->bindParam(':chasisnum', $chasisnum, PDO::PARAM_STR);
        $query->bindParam(':enginenumber', $enginenumber, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->bindParam(':userid', $userid, PDO::PARAM_INT);
        $query->bindParam(':vehicle_image', $vehicle_image, PDO::PARAM_STR);
        
        // Bind new parameters
        $query->bindParam(':current_mileage', $current_mileage, PDO::PARAM_INT);
        $query->bindParam(':manufacture_date', $manufacture_date, PDO::PARAM_STR);
        $query->bindParam(':last_service_date', $last_service_date, PDO::PARAM_STR);
        $query->bindParam(':last_service_mileage', $last_service_mileage, PDO::PARAM_INT);
        $query->bindParam(':service_interval_miles', $service_interval_miles, PDO::PARAM_INT);
        $query->bindParam(':service_interval_months', $service_interval_months, PDO::PARAM_INT);
        $query->bindParam(':insurance_expiry', $insurance_expiry, PDO::PARAM_STR);
        $query->bindParam(':registration_expiry', $registration_expiry, PDO::PARAM_STR);
        
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        
        if($lastInsertId > 0) {
            echo "<script>alert('Vehicle Details Added Successfully');</script>";
            
            // Add initial service record if last service date provided
            if(!empty($last_service_date)) {
                $service_sql = "INSERT INTO vehicle_maintenance_history(vehicle_id, maintenance_type, maintenance_date, mileage, description) 
                                VALUES(:vehicle_id, 'Initial Service', :last_service_date, :last_service_mileage, 'Initial service record')";
                $service_query = $dbh->prepare($service_sql);
                $service_query->bindParam(':vehicle_id', $lastInsertId, PDO::PARAM_INT);
                $service_query->bindParam(':last_service_date', $last_service_date, PDO::PARAM_STR);
                $service_query->bindParam(':last_service_mileage', $last_service_mileage, PDO::PARAM_INT);
                $service_query->execute();
            }
        } else {
            echo "<script>alert('Data not inserted successfully.');</script>";
        }
    } else {
        echo "<script>alert('Chasis number Or Engine number already exist. Please try again');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="description" content="Vehicle Record System">
    <title>Vehicle Record System || Add Vehicle</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .section-title {
            color: #17a2b8;
            margin-bottom: 20px;
        }
         /* Add to your existing styles */
        .image-upload-container {
            margin-bottom: 20px;
        }
        .image-preview {
            max-width: 300px;
            max-height: 200px;
            display: none;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .upload-btn-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        .upload-btn {
            border: 2px dashed #ccc;
            color: #666;
            background-color: #f8f9fa;
            padding: 30px 20px;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-btn:hover {
            border-color: #4361ee;
            background-color: #f0f5ff;
        }
        .upload-btn i {
            font-size: 24px;
            display: block;
            margin-bottom: 10px;
            color: #4361ee;
        }
        .upload-btn-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
    </style>
</head>
<body class="app sidebar-mini rtl">
    <!-- Navbar-->
    <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    
    <main class="app-content">
        <div class="row">
            <div class="col-md-12">
                <div class="tile">
                    <h2 class="text-center">Add Vehicle</h2>
                    <hr />
                    
                    <div class="tile-body">
                        <form method="post" enctype="multipart/form-data">
                             <div class="form-section">
                                <h4 class="section-title">Vehicle Image</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="image-upload-container">
                                            <div class="upload-btn-wrapper">
                                                <div class="upload-btn">
                                                    <i class="fa fa-car"></i>
                                                    <span>Click to upload vehicle image</span>
                                                    <small class="text-muted d-block">(Max 5MB, JPG/PNG/GIF)</small>
                                                </div>
                                                <input type="file" name="vehicle_image" id="vehicle_image" accept="image/*">
                                            </div>
                                            <img id="imagePreview" src="#" alt="Preview" class="image-preview">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Basic Information Section -->
                            <div class="form-section">
                                <h4 class="section-title">Basic Information</h4>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Brand Name</label>
                                        <select class="form-control" name="brandid" required>
                                            <option value="">Choose Brand Name</option>
                                            <?php
                                            $sql = "SELECT * FROM tblbrand";
                                            $query = $dbh->prepare($sql);
                                            $query->execute();
                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                            if($query->rowCount() > 0) {
                                                foreach($results as $row) {
                                                    echo '<option value="'.$row->id.'">'.$row->BrandName.'</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Vehicle Name</label>
                                        <input class="form-control" name="vehiclename" type="text" placeholder="Enter Vehicle Name" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Model Number</label>
                                        <input class="form-control" name="modelnumber" type="text" placeholder="Enter Vehicle Model Number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Registration Number</label>
                                        <input class="form-control" name="regnumber" type="text" placeholder="Enter Vehicle Registration Number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Vehicle Type</label>
                                        <select class="form-control" name="vehicletype" required>
                                            <option value="">Choose Vehicle Type</option>
                                            <option value="Two Wheeler">Two Wheeler</option>
                                            <option value="Three Wheeler">Three Wheeler</option>
                                            <option value="Four Wheeler">Four Wheeler</option>
                                            <option value="Six Wheeler">Six Wheeler</option>
                                            <option value="Eight Wheeler">Eight Wheeler</option>
                                            <option value="Ten Wheeler">Ten Wheeler</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Vehicle Subtype</label>
                                        <input class="form-control" name="vehiclesubtype" type="text" placeholder="Enter Vehicle Subtype (ex: car, truck etc)" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Variant</label>
                                        <select class="form-control" name="varient" required>
                                            <option value="">Choose Variant</option>
                                            <option value="CNG">CNG</option>
                                            <option value="Petrol">Petrol</option>
                                            <option value="Diesel">Diesel</option>
                                            <option value="Electric">Electric</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Transmission</label>
                                        <select class="form-control" name="transmission" required>
                                            <option value="">Choose Transmission</option>
                                            <option value="Automatic">Automatic</option>
                                            <option value="Manual">Manual</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Chassis Number</label>
                                        <input class="form-control" name="chasisnum" type="text" placeholder="Enter Chassis Number" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Engine Number</label>
                                        <input class="form-control" name="enginenumber" type="text" placeholder="Enter Engine Number" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" placeholder="Enter Description"></textarea>
                                </div>
                            </div>
                            
                            <!-- Maintenance Information Section -->
                            <div class="form-section">
                                <h4 class="section-title">Maintenance Information</h4>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Current Mileage</label>
                                        <input class="form-control" name="current_mileage" type="number" placeholder="Enter current mileage" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Manufacture Date</label>
                                        <input class="form-control datepicker" name="manufacture_date" type="text" placeholder="YYYY-MM-DD" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Last Service Date</label>
                                        <input class="form-control datepicker" name="last_service_date" type="text" placeholder="YYYY-MM-DD">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Last Service Mileage</label>
                                        <input class="form-control" name="last_service_mileage" type="number" placeholder="Mileage at last service">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Service Interval (Miles)</label>
                                        <input class="form-control" name="service_interval_miles" type="number" value="5000" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label">Service Interval (Months)</label>
                                        <input class="form-control" name="service_interval_months" type="number" value="6" required>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Document Information Section -->
                            <div class="form-section">
                                <h4 class="section-title">Document Information</h4>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Insurance Expiry Date</label>
                                        <input class="form-control datepicker" name="insurance_expiry" type="text" placeholder="YYYY-MM-DD" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label">Registration Expiry Date</label>
                                        <input class="form-control datepicker" name="registration_expiry" type="text" placeholder="YYYY-MM-DD" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group text-center">
                                <input type="submit" name="submit" class="btn btn-primary btn-lg" value="Add Vehicle">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Essential javascripts for application to work-->
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="../js/plugins/pace.min.js"></script>
    <!-- Datepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
        $(document).ready(function(){
            // Initialize datepicker
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });
            
            // Set default dates for document expiry (1 year from now)
            let oneYearLater = new Date();
            oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);
            let formattedDate = oneYearLater.toISOString().split('T')[0];
            
            $('input[name="insurance_expiry"]').val(formattedDate);
            $('input[name="registration_expiry"]').val(formattedDate);
            
            // Set manufacture date to 1 year ago by default
            let oneYearAgo = new Date();
            oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);
            let formattedManufactureDate = oneYearAgo.toISOString().split('T')[0];
            $('input[name="manufacture_date"]').val(formattedManufactureDate);

             function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    
                    reader.onload = function(e) {
                        $('#imagePreview').attr('src', e.target.result);
                        $('#imagePreview').show();
                    }
                    
                    reader.readAsDataURL(input.files[0]);
                }
            }
            
            $("#vehicle_image").change(function() {
                readURL(this);
            });
        });
    </script>
</body>
</html>