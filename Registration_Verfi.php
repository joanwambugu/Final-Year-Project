<?php
// PHP session is optional here if this script is only handling AJAX post requests.
// session_start(); 
include "db2.php"; // Assumes $con is the mysqli connection object

// --- Configuration and Initialization ---
// Ensure the database connection $con is available via the include
if (!isset($con) || $con->connect_error) {
    // Check if $con is set and if it's connected without error
    die("<div class='alert alert-danger'>
            <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
            <b>Database connection failed. Check 'db2.php' configuration.</b>
         </div>");
}

if (isset($_POST["f_name"])) {
    // 1. Collect and SAFELY Initialize Input
    $f_name     = isset($_POST["f_name"]) ? trim($_POST["f_name"]) : '';
    $l_name     = isset($_POST["l_name"]) ? trim($_POST["l_name"]) : '';
    $email      = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password   = isset($_POST['password']) ? $_POST['password'] : '';
    $repassword = isset($_POST['repassword']) ? $_POST['repassword'] : '';
    $mobile     = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
    $address1   = isset($_POST['address1']) ? trim($_POST['address1']) : '';
    // Note: address2 is optional, so it is allowed to be empty
    $address2   = isset($_POST['address2']) ? trim($_POST['address2']) : ''; 
    // $cnic = isset($_POST['cnic']) ? trim($_POST['cnic']) : ''; // CNIC REMOVED
    $user_type  = isset($_POST ['user_type']) ? $_POST ['user_type'] : '';

    // 2. Define Validation Patterns
    $name_pattern       = "/^[a-zA-Z ]+$/";
    $email_pattern      = "/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/"; 
    $mobile_pattern     = "/^[0-9]+$/";
    // $cnic_pattern = "/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/"; // CNIC PATTERN REMOVED
    
    // --- START Validation Checks ---

    // 3. Check for mandatory empty fields (CNIC check removed)
    if (empty($f_name) || empty($l_name) || empty($email) || empty($password) || empty($repassword) ||
        empty($mobile) || empty($address1) || empty($user_type)) {
        
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>PLease Fill all fields..!</b>
              </div>";
        exit();
    } 
    
    // 4. Validate names
    if (!preg_match($name_pattern, $f_name) || !preg_match($name_pattern, $l_name)) {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Names must only contain letters and spaces.</b>
              </div>";
        exit();
    }
    
    // 5. Validate email format
    if (!preg_match($email_pattern, $email)) {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>The email address is not valid.</b>
              </div>";
        exit();
    }
    
    // 6. Validate password length and match
    if (strlen($password) < 9) {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Password must be 9 characters or more.</b>
              </div>";
        exit();
    }
    if ($password != $repassword) {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Passwords do not match.</b>
              </div>";
        exit();
    }
    
    // 7. Validate mobile number
    if (!preg_match($mobile_pattern, $mobile) || strlen($mobile) !== 11) {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Mobile number must be exactly 11 digits (e.g., 03XXXXXXXXX).</b>
              </div>";
        exit();
    }

    // 8. CNIC validation checks removed
    
    // --- END Validation Checks ---

    // 9. CNIC existence check removed
    
    // 10. Check for existing Email (Secure: Prepared Statements)
    $stmt_email_user = $con->prepare("SELECT user_id FROM user_info WHERE email = ? LIMIT 1");
    $stmt_email_user->bind_param("s", $email);
    $stmt_email_user->execute();
    $stmt_email_user->store_result();
    
    $stmt_email_admin = $con->prepare("SELECT id FROM admin WHERE email = ? LIMIT 1");
    $stmt_email_admin->bind_param("s", $email);
    $stmt_email_admin->execute();
    $stmt_email_admin->store_result();
    
    if ($stmt_email_user->num_rows > 0 || $stmt_email_admin->num_rows > 0) {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Email Address is already in use. Please try another.</b>
              </div>";
        $stmt_email_user->close();
        $stmt_email_admin->close();
        exit();
    }
    $stmt_email_user->close();
    $stmt_email_admin->close();


    // --- User Registration (Insertion) ---
    
    // 11. Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
    
    // 12. Insert into user_info (Secure: Prepared Statement - CNIC column removed)
    $sql_user_info = "INSERT INTO user_info 
        (first_name, last_name, email, password, mobile, address1, address2, user_type) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
    $stmt_user = $con->prepare($sql_user_info);
    // Bind 8 parameters (s*8)
    $stmt_user->bind_param(
        "ssssssss", 
        $f_name, 
        $l_name, 
        $email, 
        $hashed_password, 
        $mobile, 
        $address1, 
        $address2, 
        $user_type
    );
    
    if ($stmt_user->execute()) {
        
        // 13. Handle Seller Registration (CNIC field removed from insert)
        if ($user_type === 'seller') {
            
            // CRITICAL: Safely retrieve the newly created user_id from the user_info table.
            $seller_id = $con->insert_id; 
            
            // Insert into admin table (Secure: Prepared Statement - CNIC column removed)
            $sql_admin_info = "INSERT INTO admin 
                (name, email, password, seller_or_admin, seller_id) 
                VALUES (?, ?, ?, ?, ?)";
                
            $stmt_admin = $con->prepare($sql_admin_info);
            // Bind 5 parameters: 4 strings, 1 integer (s*4, i)
            $stmt_admin->bind_param(
                "sssi", 
                $f_name, 
                $email, 
                $hashed_password, 
                $user_type, 
                $seller_id
            );
            
            if ($stmt_admin->execute()) {
                $stmt_admin->close();
                echo "<div class='alert alert-success'>
                        <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                        <b>Seller account registered successfully!</b>
                        <small><b><i><a href='login3231xp27w.php'><blink> Login Click Here </blink></a></i></b></small>
                      </div>";
                $stmt_user->close();
                exit();
            } else {
                echo "<div class='alert alert-danger'>
                        <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                        <b>Seller registration failed at admin table. Contact Admin.</b>
                      </div>";
                $stmt_admin->close();
                $stmt_user->close();
                exit();
            }
        } 
        // 14. Handle Customer Registration Success
        else if ($user_type === 'customer') {
            echo "<div class='alert alert-success'>
                    <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                    <b>Customer account registered successfully!</b>
                    <small><b><i><a href='login.php'><blink> Login Click Here </blink></a></i></b></small>
                  </div>";
            $stmt_user->close();
            exit();
        }
    } 
    // 15. Handle General Insertion Failure
    else {
        echo "<div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Your account was not registered. Please connect to Admin. (Database Error: " . $stmt_user->error . ")</b>
              </div>";
        $stmt_user->close();
        exit();
    }
}
?>