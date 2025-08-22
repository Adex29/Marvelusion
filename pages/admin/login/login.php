<?php

    if(!isset($_SESSION)){
        session_start();
      }
    if(isset($_SESSION['adminID'])){
        header('location:../cinemas/cinemas.php');
    }
    if(isset($_GET['url'])){
        $url = $_GET['url'];
    }

    include'../../../../Marvelusion/classes/users.php';
    include'../../../../Marvelusion/database/ConnectDB.php';
    $connection = connect();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-page">
            <div class="form">
                <form class="login-form" action="" method="post" enctype="multipart/form-data">
                <input type="text" placeholder="username" name="email" required/>
                <input type="password" placeholder="password" name="password" required/>
                <button type="submit" name="login" value="Submit Form">login</button>
                <p class="message">Admin Login</p>
                </form>


                <?php
                 $email = "";
                 $password = "";

                if(isset($_POST['email'])){
                    $email = $_POST['email'];
                }
                if(isset($_POST['password'])){
                    $password = $_POST['password'];
                }
                
                    if(isset($_POST['login'])){
                        $user = new Users();
                        $result = $user->loginUser($connection, $email, $password);
                        $row = $result->fetch_assoc();
                        if($result->num_rows>0){
                            $userId = $row['userId'];
                            if($row['access'] == "admin"){
                                $_SESSION['adminID'] = $userId;
                                $_SESSION['email'] = $row['email'];
                                $_SESSION['role'] = $row['access'];
                                $_SESSION['name'] = $row['first_name'] . " " . $row['last_name'];
                                $_SESSION['profile_picture'] = $row['profile_picture'];
                                if(!empty($url)){
                                    header('location: ' . $url);
                                } else {
                                    header('location:../cinemas/cinemas.php');
                                }
                                exit();

                            }else{
                                echo '<script>alert("Invalid Username or Password");</script>';
                            }


                        }else{
                            echo '<script>alert("Invalid Username or Password");</script>';
                        }
                    }

                ?>


            </div>
    </div>
</body>
<script src="script.js"></script>
</html>