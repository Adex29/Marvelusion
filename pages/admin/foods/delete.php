<?php 

    require '../../../classes/foods.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $food = new Foods();
        
        $food->archiveFood($connection, $id);
        header('location: foods.php');
        
    }
?>