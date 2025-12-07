<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RemindMate-User Profile</title>
    <link rel="icon" type="image/x-icon" href="../image/favicon/favicon.ico">
    <link rel="icon" type="image/x-icon" href="../image/favicon/favicon-16x16.png" >
    <link rel="icon" type="image/x-icon" href="../image/favicon/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/x-icon" href="../image/favicon/android-chrome-192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="../src/image/favicon/apple-touch-icon.png" sizes="180x180">
    <link rel="stylesheet" href="profile.css">
    <style>
        .bac{
            background-color:grey;
        }
        .set{
           padding:5px;
        }
    </style>
</head>
<body>
    <div class="bac">
    <header>
        <div class="nav-container">
            <div class="logo">
                <a href="#">
                    <img src="Logo.png" alt="Remindmate Logo" width="100px" height="100px">
                </a>
            </div>
            <h1 id="brand-name">REMINDMATE</h1>
            <div class="nav-buttons">
            <a href="profile.html">
                    <!--<img src="profile_pic.png" alt="Description of image" width="60px" height="60px">-->
                </a>
            </div> 
        </div>
        <div class="nav-bar">
        <a href="../home/rhome.html">Home</a>|
            <a href="../keshi/index.php">Reminder</a>
            <a href="../shakya/rcontact.html">contact</a>|
            <a href="../shakya/rabout.html">About Us</a>
        </div>
    </header>
</header>
<?php

require 'config.php';

// Check if POST variables are set to avoid undefined key errors
$fname = isset($_POST["first-name"]) ? $_POST["first-name"] : null;
$lname = isset($_POST["last-name"]) ? $_POST["last-name"] : null;
$email = isset($_POST["email"]) ? $_POST["email"] : null;
$pass = isset($_POST["password"]) ? $_POST["password"] : null;
$phone = isset($_POST["phone-number"]) ? $_POST["phone-number"] : null;
$redday = isset($_POST["registered-date"]) ? $_POST["registered-date"] : null;
$gend = isset($_POST["gender"]) ? $_POST["gender"] : null;
$DOB = isset($_POST["dob"]) ? $_POST["dob"] : null;
$aline1 = isset($_POST["address-line1"]) ? $_POST["address-line1"] : null;
$aline2 = isset($_POST["address-line2"]) ? $_POST["address-line2"] : null;
$city = isset($_POST["city"]) ? $_POST["city"] : null;

if ($fname && $lname && $email && $pass && $phone && $redday && $gend && $DOB && $aline1 && $aline2 && $city) {
    // Insert data into the table
    $sql = "INSERT INTO sin (FirstName, LastName, Emails, Password, PhoneNumber, RegisterDate, Gender, DOB, Adressline1, Adressline2, City) 
            VALUES ('$fname', '$lname', '$email', '$pass', '$phone', '$redday', '$gend', '$DOB', '$aline1', '$aline2', '$city')";
    
    if ($con->query($sql)) {
        echo "Data inserted successfully";

    } else {
        echo "Error: " . $con->error;
    }
}

// Query to fetch data from the table
$que = "SELECT FirstName, LastName, Emails, Password, PhoneNumber, RegisterDate, Gender, DOB, Adressline1, Adressline2, City FROM sin";
$result = $con->query($que);

if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>First Name</th><th>Last Name</th><th>Email</th><th>Password</th><th>Phone Number</th><th>Register Date</th>
          <th>Gender</th><th>Date of Birth</th><th>Address Line 1</th><th>Address Line 2</th><th>City</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row["FirstName"]."</td><td>".$row["LastName"]."</td><td>".$row["Emails"]."</td><td>".$row["Password"]."</td>
              <td>".$row["PhoneNumber"]."</td><td>".$row["RegisterDate"]."</td><td>".$row["Gender"]."</td><td>".$row["DOB"]."</td>
              <td>".$row["Adressline1"]."</td><td>".$row["Adressline2"]."</td><td>".$row["City"]."</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No records found";
}

$con->close();
?>

    </body>
</html>

<html>
    <head></head>
    <body>
        <form action="profileupdate.php" method="post">
            <input type="submit" value="update">
        </form>
    </body>
</html>

<html>
    <head></head>
    <body>
    <form action="profiledelete.php" method="post">
        <input type="submit" value="Delete">
    </form>
    </body>
</html>