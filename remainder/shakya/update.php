<?php

require 'config.php';

$fname= $_POST["first-name"];
$lname = $_POST["last-name"];
$email = $_POST["email"];
$pass = $_POST["password"];
$phone = $_POST["phone-number"];
$redday = $_POST["registered-date"];
$gend = $_POST["gender"];
$DOB = $_POST["dob"];
$aline1 = $_POST["address-line1"];
$aline2 = $_POST["address-line2"];
$city = $_POST["city"];

if(empty($fname)||empty($lname)||empty($email)||empty($pass)||empty($phone)||empty($redday)||empty($gend)||empty($DOB)||empty($aline1)||empty($aline2)||empty($city))
{
    echo "All Reruired";
}
else{
    $sql="UPDATE sin set LastName='$lname',Emails='$email',Password='$pass',PhoneNumber='$phone',RegisterDate='$redday',Gender='$gend',DOB='$DOB',Adressline1='$aline1',Adressline2='$aline2',City='$city' WHERE FirstName='$fname' ";

    if($con->query($sql))
    {
        header("location:http://localhost/WebPage/profile.php");
    }
    else{
        echo "Not Updated";
    }
}
$con->close();
?>