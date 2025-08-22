<?php
	

	//if(!isset($_SESSION)){
	//	session_start();
	//}
	//if (isset($_SESSION['user'])) {

		class Movies{

			private $title;
			private $synopsis;
			private $cast;
			private $director;
			private $duration;
			private $status;
			private $archive;
			private $poster;
			private $rating;
            private $genre;
            private $trailer;
			
			function __construct($title = "", $synopsis = "", $cast = "", $director = "", $duration = "", $status = 0, $poster = "", $rating = "", $genre = "", $trailer = ""){
				$this->title = $title;
				$this->synopsis = $synopsis;
				$this->cast = $cast;
				$this->director = $director;
				$this->duration = $duration;
				$this->status = $status;
				$this->archive = 1;
				$this->poster = $poster;
				$this->rating = $rating;
				$this->genre = $genre;
				$this->trailer = $trailer;
				
			}

			function addMovie($connection){
				$query = "insert into movies (title, synopsis, cast, director, duration, status ,archive, poster, rating, genre, trailer) values ('$this->title', '$this->synopsis', '$this->cast', '$this->director', '$this->duration', '$this->status', '$this->archive', '$this->poster', '$this->rating', '$this->genre', '$this->trailer');";
				$connection->query($query) or die($connection->error);
			}

			function editMovie($connection, $movieid){
				$query = "update movies set title = '$this->title', synopsis = '$this->synopsis', cast = '$this->cast', director = '$this->director', duration = '$this->duration', status = '$this->status', poster = '$this->poster', rating = '$this->rating', genre = '$this->genre', trailer = '$this->trailer' where movieid = $movieid;";
				return $connection->query($query) or die($connection->error);
			}

			function viewMovie($connection){
    			$query = "select * from movies order by movieId desc;";
   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}

			function viewCinema($connection){
    			$query = "SELECT *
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

			function viewIndivMovie($connection, $movieid){
    			$query = "select * from movies where movieid = $movieid;";
   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}


			function archiveMovie($connection, $movieid){
			    $query = "UPDATE movies SET archive = '0' WHERE movieid = '$movieid';";
			    if ($connection->query($query) === TRUE) {
			        echo '<script>alert("Record updated successfully");</script>';
			    } else {
					
			        echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			    }
			}

		}



	/*}else{
		echo "Please Login";
	}*/

	
?>