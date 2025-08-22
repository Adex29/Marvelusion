<?php 
    require '../../../classes/foods.php';
    require '../../../database/ConnectDB.php';

    $connection = connect();
    $food = new Foods();
   
    $id = $_POST['id'];
    $isChecked = $_POST['active'];

    if($isChecked == 'true') {
        $food->activate($connection, $id);        
    } else {
        $food->deactivate($connection, $id); 
    }
?>