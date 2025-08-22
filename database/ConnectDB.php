<?php

    function connect(){

        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "mbsdb";

        $connection = new mysqli($servername, $username, $password, $database);

        if ($connection->connect_error){
            die ("Connection Failed!" . $connection->connect_error);
        }else{
            return $connection;
        }
    }
?>
   