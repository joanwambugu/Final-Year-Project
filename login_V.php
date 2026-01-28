<?php
include "db/db.php";
session_start();

// Check if both email and password were submitted
if (isset($_POST["email"]) && isset($_POST["password"])) {
    
    $email = trim($_POST["email"]);
    $password = $_POST["password"]; // Keep this as plain text for verification
    
    // 1. Check if the user exists in the database using a Prepared Statement
    // This protects against SQL Injection.
    $stmt = $con->prepare("SELECT user_id, first_name, last_name, password FROM user_info WHERE email = ? LIMIT 1");
    
    // Bind the email parameter as a string
    if ($stmt === false) {
        // Handle preparation error
        echo "<div class='alert alert-danger' role='alert'>Database query preparation failed.</div>";
        exit();
    }
    
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $stored_hash = $row['password'];

        // 2. Verify the plain-text password against the secure hash
        if (password_verify($password, $stored_hash)) {
            // SUCCESS: Credentials are valid.
            $_SESSION["uid"] = $row["user_id"];
            $_SESSION["name"] = $row["first_name"];
            $_SESSION["lnam"] = $row["last_name"];
            
            $FT = $_SESSION["name"];
            $LT = $_SESSION["lnam"];
            
            echo "<div class='alert alert-success' role='alert'>Welcome <b>$FT $LT</b><br>login is Success</div>";
            
            $stmt->close();
            exit();
            
        } else {
            // FAILURE: Password incorrect.
            echo "<div class='alert alert-danger' role='alert'><span style='color:red;'>Please Check Email And Password Again Enter</span></div>";
            $stmt->close();
            exit();
        }
        
    } else {
        // FAILURE: Email not found in user_info table.
        // For complete security, you should also check the 'admin' table here
        // or just return the same generic error for user_info failure.
        echo "<div class='alert alert-danger' role='alert'><span style='color:red;'>Please Check Email And Password Again Enter</span></div>";
        $stmt->close();
        exit();
    }
}
?>