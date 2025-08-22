<?php 

    require '../../../classes/Promos.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $promo = new Promos();
        
        $promo->archivePromo($connection, $id);
        header('location: promo_slider.php');
        
    }
?>