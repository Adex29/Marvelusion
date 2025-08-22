<?php 
    require '../../../classes/cinemas.php';
    require '../../../database/ConnectDB.php';

    $connection = connect();
    $cinema = new Cinemas();
   
    $id = $_POST['id'];
    $isChecked = $_POST['active'];

    if($isChecked == 'true') {
        $cinema->activate($connection, $id);        
    } else {
        $cinema->deactivate($connection, $id); 
    }
?>