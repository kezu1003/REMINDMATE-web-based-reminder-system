<?php
include 'connect.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];

    $sql="delete from admin where id=$id";
    $result=mysqli_query($con,$sql);
    if($result){
        echo "<script>
                alert('Deleted successfully!');
                window.location.href = 'Display.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Error: Unable to Delete admin.');
              </script>";
        die(mysqli_error($con));
        //die("Connection failed: " . $con->connect_error);
    }
}
?>
