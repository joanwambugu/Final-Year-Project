<?php
session_start();
// Assuming ../db/db2.php establishes a connection named $con (a mysqli object)
require "../db/db2.php";

// ⚠️ FIXED: The original code incorrectly overwrote the entire $_SESSION array.
// We now store the admin ID in a dedicated local variable $admin_id.
// It is assumed $_SESSION['admin_id'] holds the ID of the logged-in user.
if (!isset($_SESSION['admin_id'])) {
    // Should redirect to login or show an error if not logged in
    exit('Unauthorized access.');
}

// Store the ID safely as an integer (for bind_param later)
$admin_id = (int)$_SESSION['admin_id'];

if (isset($_POST["name"])) {

    $name = $_POST["name"];
    $password = $_POST['password'];
    $name_validation_regex = "/^[a-zA-Z ]+$/"; 
    
    // --- Validation Checks ---
    if(empty($name) || empty($password) ){
        
        echo "
            <div class='alert alert-warning'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><b>Please Fill all fields..!</b>
            </div>
        ";
        exit();
    } 
    
    if(!preg_match($name_validation_regex,$name)){
        echo "
            <div class='alert alert-warning'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>The name '$name' is not valid (only letters and spaces allowed).!</b>
            </div>
        ";
        exit();
    }

    if(strlen($password) < 9 ){
        echo "
            <div class='alert alert-warning'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Password is weak, must be at least 9 characters long.</b>
            </div>
        ";
        exit();
    }
    // --- End Validation Checks ---
        
    // ⚠️ IMPROVED SECURITY: Increased Bcrypt cost from 8 to 10 for better protection.
    $password_hash = password_hash($password, PASSWORD_BCRYPT, ["COST" => 10]);
    
    
    // ⚠️ FIX & IMPROVEMENT: Removed redundant SELECT query and inefficient WHILE loop.
    // Proceed directly to the UPDATE using a Prepared Statement to prevent SQL Injection.
    
    if (isset($con) && $con instanceof mysqli) {
        
        // Prepare the SQL statement
        $stmt = $con->prepare("UPDATE admin SET name = ?, password = ? WHERE id = ?");
        
        // Bind parameters: 's' for string (name), 's' for string (hash), 'i' for integer (id)
        $stmt->bind_param("ssi", $name, $password_hash, $admin_id); 
        
        if($stmt->execute()){
            
            // Check if any rows were actually affected
            if ($stmt->affected_rows > 0) {
                echo "
                    <div class='alert alert-success'>
                        <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                        <b>Your Account is Successfully Updated.</b>
                    </div>
                ";
            } else {
                // This means the ID was valid, but no changes were made (e.g., submitting the same data)
                echo "
                    <div class='alert alert-info'>
                        <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                        <b>No changes were made to your account.</b>
                    </div>
                ";
            }
            $stmt->close();
            exit();

        } else {
            // Database query failed
            $stmt->close();
            echo "
                <div class='alert alert-danger'>
                    <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                    <b>Database Error: Could not update the account.</b>
                </div>
            ";
            exit();
        }
    } else {
         echo "
            <div class='alert alert-danger'>
                <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
                <b>Database connection failed.</b>
            </div>
        ";
        exit();
    }
}
?>