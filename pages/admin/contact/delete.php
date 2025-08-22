<?php 

    require '../../../classes/Reviews.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $review = new Reviews();
        
        $review->archiveReview($connection, $id);
        header('location: Reviews.php');
        
    }
?>