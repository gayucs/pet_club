<?php
session_start();
if(isset($_POST['save']))
{
    extract($_POST);
    include 'conn.php';
    $sql=mysqli_query($conn,"SELECT * FROM reg where Email='$email' and Password='md5($pass)'");
    $row  = mysqli_fetch_array($sql);
    if(is_array($row))
    {
       echo "thankyou";
        header("Location: index.html"); 
    }
    else
    {
        echo "Invalid Email ID/Password";
    }
}
?>
