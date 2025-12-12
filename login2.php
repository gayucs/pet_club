<?php      
    include('conn.php');  
    $userid = $_POST['userid'];  
    $password = $_POST['password'];  
      
        //to prevent from mysqli injection  
        $userid = stripcslashes($userid);  
        $password = stripcslashes($password);  
        $userid = mysqli_real_escape_string($conn, $userid);  
        $password = mysqli_real_escape_string($conn, $password);  
      
        $sql = "select *from reg where userid = '$userid' and password = '$password'";  
        $result = mysqli_query($conn, $sql);  
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);  
        $count = mysqli_num_rows($result);  
          
        if($count == 1){  
            				        header("Location:index.html");
        }  
        else{  
            echo "<h1> Login failed. Invalid username or password.</h1>";  
        }     
?>  