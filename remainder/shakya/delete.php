<?php

require 'config.php';

// Safely retrieve POST data
$fname = $_POST["first-name"];

// SQL query
$sql = "DELETE FROM sin WHERE FirstName='$fname'";

if($con->query($sql)) {
    echo "Deleted";
    // Redirect after deletion
    header("Location: http://localhost/WebPage/profile.php");
} else {
    echo "Not Deleted";
}

$con->close();
?>
