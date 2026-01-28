<?php

class Database
{
    
    private $con;
    // Database credentials
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "fyp";

    public function connect(){
        // Create the connection object
        $this->con = new Mysqli($this->host, $this->user, $this->pass, $this->db);

        // Check for connection error
        if ($this->con->connect_error) {
            // Output an error and stop execution if connection fails
            die("Database connection failed. Check 'db2.php'. " . $this->con->connect_error);
        }

        return $this->con;
    }
}

// Instantiate the class and assign the connection object to the global $con variable.
$database = new Database();
$con = $database->connect();

?>