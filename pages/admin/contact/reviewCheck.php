<?php 
    require '../../../classes/reviews.php';
    require '../../../database/ConnectDB.php';

    $connection = connect();
    $reviews = new Reviews();
   
    $id = $_POST['id'];
    $isChecked = $_POST['active'];

    if($isChecked == 'true') {
        $reviews->activate($connection, $id);        
    } else {
        $reviews->deactivate($connection, $id); 
    }
?>