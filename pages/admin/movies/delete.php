<?php 

    require '../../../classes/Movies.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $movie = new Movies();
        
        $movie->archiveMovie($connection, $id);
        header('location: movie.php');
        
    }
?>