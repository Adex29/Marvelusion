<?php 

    require '../../../classes/Users.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $user = new Users();
        
        $user->archiveUser($connection, $id);
        header('location: Users.php');
        
    }
?>