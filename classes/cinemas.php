<?php

            // require '../../Marvelusion/database/ConnectDB.php';
            // $connection = connect();

	class Cinemas{

		private $name;
		private $movieid;
		private $ticket_price;
		private $start_date;
		private $end_date;
		private $isAvailable;
		private $archive;
			
		function __construct($name = "", $movieid = "", $ticket_price = "", $start_date = "", $end_date = ""){
			$this->name = $name;
			$this->movieid = $movieid;
			$this->ticket_price = $ticket_price;
			$this->start_date = $start_date;
			$this->end_date = $end_date;
			$this->isAvailable = 1;
			$this->archive = 1;
		}

		function addCinema($connection){
			$query = "insert into cinemas (name, movieId, ticket_price, start_date, end_date, isAvailable, archive) values ('$this->name', '$this->movieid', '$this->ticket_price', '$this->start_date', '$this->end_date', '$this->isAvailable', '$this->archive');";
			$connection->query($query) or die($connection->error);
		}

		function editCinema($connection, $cinemaId){
			$query = "update cinemas set name = '$this->name', movieid = '$this->movieid', ticket_price = '$this->ticket_price', start_date = '$this->start_date', end_date = '$this->end_date', isAvailable = '$this->isAvailable', archive = '$this->archive' where cinemaId = $cinemaId;";
				$connection->query($query) or die($connection->error);
		}

		function viewCinema($connection){
    		$query = "SELECT cinemas.cinemaId, cinemas.name, cinemas.start_date, cinemas.end_date, cinemas.archive, movies.title, isActive
				FROM cinemas
				INNER JOIN movies ON cinemas.movieId = movies.movieId
				ORDER BY cinemas.cinemaId DESC;
				";


   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function viewIndivCinema($connection, $cinemaId){
    		$query = "select * from cinemas where cinemaId = $cinemaId;";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function archiveCinema($connection, $cinemaId){
			$query = "UPDATE cinemas SET archive = '0' WHERE cinemaId = '$cinemaId';";
			if ($connection->query($query) === TRUE) {
			    echo '<script>alert("Record updated successfully");</script>';
			} else {
					
			    echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

		function activate($connection, $cinemaId){
			$query = "UPDATE cinemas SET isActive = '1' WHERE cinemaId = '$cinemaId';";
			if ($connection->query($query) === TRUE) {
				echo '<script>alert("Record updated successfully");</script>';
			} else {
				
				echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

		function deactivate($connection, $cinemaId){
			$query = "UPDATE cinemas SET isActive = '0' WHERE cinemaId = '$cinemaId';";
			if ($connection->query($query) === TRUE) {
				echo '<script>alert("Record updated successfully");</script>';
			} else {
				
				echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

	}

	//$obj = new cinemas("bebebe", "1", "557", "2023-05-05", "2023-05-07");
	//$obj->addCinema($connection);
	//$obj->editCinema($connection, 2);
	//$obj->archiveCinema($connection, 3);
	//$result = $obj->loginUser($connection, "jayarbaniqued@gmail.com", "Dexd");
	//$num_result = $result->num_rows;
	//echo $num_result;
?>
