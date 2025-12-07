<?php
require 'config.php'; // Include your database configuration

// Retrieve form data and ensure all fields are properly set
$fname = $_POST['first-name'] ?? null;
$lname = $_POST['last-name'] ?? null;
$email = $_POST['email'] ?? null;
$pass = $_POST['password'] ?? null;
$phone = $_POST['phone-number'] ?? null;
$redday = $_POST['registered-date'] ?? null;
$gend = $_POST['gender'] ?? null;
$dob = $_POST['dob'] ?? null;
$aline1 = $_POST['address-line1'] ?? null;
$aline2 = $_POST['address-line2'] ?? null;
$city = $_POST['city'] ?? null;

// Check if all fields are filled
if ($fname && $lname && $email && $pass && $phone && $redday && $gend && $dob && $aline1 && $aline2 && $city) {
    // Prepare an SQL query to insert the data into the database
    $sql = "INSERT INTO sin (FirstName, LastName, Emails, Password, PhoneNumber, RegisterDate, Gender, DOB, Adressline1, Adressline2, City) 
            VALUES ('$fname', '$lname', '$email', '$pass', '$phone', '$redday', '$gend', '$dob', '$aline1', '$aline2', '$city')";

    // Execute the query
    if ($con->query($sql) === TRUE) {
        echo "Data inserted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }
} else {
    echo "Please fill in all the required fields.";
}

// Close the connection
$con->close();
?>
