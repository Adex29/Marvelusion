<?php 
    require '../../../classes/promos.php';
    require '../../../database/ConnectDB.php';

    $connection = connect();
    $promo = new Promos();
   
    $id = $_POST['promoID'];
    $isChecked = $_POST['active'];

    if($isChecked == 'true') {
        $promo->activatePromo($connection, $id);        
    } else {
        $promo->deactivatePromo($connection, $id); 
    }
?>