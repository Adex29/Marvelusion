<?php

    if(!isset($_SESSION)){
        session_start();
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
    <title>Login</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../navbar.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../navbar.php'?>

    <div class="login-container">
        <div class="login-page">
            <div class="form">
                <form class="register-form hide none" action="" method="post" enctype="multipart/form-data">
                <input type="text" placeholder="First Name" name="first_name" required/>
                <input type="text" placeholder="Last Name" name="last_name" required/>
                <input type="text" placeholder="Email" name="email" required/>
                <input type="password" placeholder="Password" name="password" required/>
                <input type="text" placeholder="Phone" name="phone" required/>
                <label for="image">Profile Picture (optional)</label>
                <input type="file" placeholder="Picture"  name="image"/>
                <button type="submit" name="create" value="Submit Form">create</button>
                <p class="message">Already registered? <a href="#">Sign In</a></p>
                </form>
                <form class="login-form" action="" method="post" enctype="multipart/form-data">
                <input type="text" placeholder="username" name="email" required/>
                <input type="password" placeholder="password" name="password" required/>
                <button type="submit" name="login" value="Submit Form">login</button>
                <p class="message">Not registered? <a href="#">Create an account</a></p>
                </form>


                <?php

                $first_name = "";
                $last_name = "";
                $email = "";
                $password = "";
                $phone = "";
                $profile_picture = "";
                $match = 0;

                if(isset($_FILES['image'])){
                    $img_name = $_FILES['image']['name'];
                    $img_size = $_FILES['image']['size'];
                    $tmp_name = $_FILES['image']['tmp_name'];
                    $error = $_FILES['image']['error'];

                    // Check for upload errors
                    if ($error !== UPLOAD_ERR_OK) {
                       // echo '<script>alert("Upload failed with error");</script>';
                        //echo "Upload failed with error code " . $error;
                    } else {
                        // Check file size limit
                        if ($img_size > 12500000) {
                                echo '<script>alert("File size exceeds limit");</script>';
                                //echo "File size exceeds limit";
                        } else {
                            // Check file extension
                            $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                            $valid_ext = array('jpg', 'jpeg', 'png', 'gif');
                            if (!in_array($ext, $valid_ext)) {
                                    echo '<script>alert("Invalid file extension");</script>';
                                    //echo "Invalid file extension";
                            } else {
                                $profile_picture = "../../../resources/user-picture/$img_name";  
                                move_uploaded_file($tmp_name, $profile_picture);
                            }
                        }
                    }
                }


                if(isset($_POST['first_name'])){
                        $first_name = $_POST['first_name'];
                    }
                    if(isset($_POST['last_name'])){
                        $last_name = $_POST['last_name'];
                    }
                    if(isset($_POST['email'])){
                        $email = $_POST['email'];
                    }
                    if(isset($_POST['password'])){
                        $password = $_POST['password'];
                    }
                    if(isset($_POST['phone'])){
                        $phone = $_POST['phone'];
                    }
                    if(isset($_POST['profile_picture'])){
                        $profile_picture = $_POST['profile_picture'];
                    }

                    if(isset($_POST['create'])){
                        $user = new Users("$first_name", "$last_name", "$email", "$password", "$phone", "user", "$profile_picture");
                        $result = $user->viewUser($connection);
                        while ($row = $result->fetch_assoc()) {

                            if($row['email'] == $email){
                                $match++;
                            }
                        }
                        
                        if($match>0){
                            echo "<script>alert('The email $email is taken');</script>";
                        }else{
                            $user->addUser($connection);
                            echo "<meta http-equiv='refresh' content='0;url=login.php'>";
                        }
                        
                    }

                    if(isset($_POST['login'])){
                        $user = new Users();
                        $result = $user->loginUser($connection, $email, $password);
                        $row = $result->fetch_assoc();
                        if($result->num_rows>0){
                            $userId = $row['userId'];
                            if($row['access'] == "user" || $row['access'] == "admin"){
                                $_SESSION['user'] = $email;
                                $_SESSION['userId'] = $userId;
                                $_SESSION['user_name'] = $row['first_name'] . " " . $row['last_name'];
                                $_SESSION['profile_picture'] = $row['profile_picture'];
                                if(!empty($url)){
                                    header('location: ' . $url);
                                } else {
                                    header('location:../home/home.php');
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
<script src="../navbar.js"></script>
</html>