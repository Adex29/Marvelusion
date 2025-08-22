<?php 

    require '../../../classes/cinemas.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $cinema = new Cinemas();
        
        $cinema->archiveCinema($connection, $id);
        header('location: cinemas.php');
        
    }
?>