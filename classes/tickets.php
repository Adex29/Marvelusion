<?php

 // require '../../Marvelusion/database/ConnectDB.php';
 //            $connection = connect();

	
		class Tickets{

			private $userId;
			private $movieId;
			private $cinemaId;
			private $quantity;
			private $date;
			private $schedule;
			private $seats;
			private $subtotal;
			private $foodtotal;
			private $total;
			private $archive;

			
			function __construct($userId = "", $movieId = "", $cinemaId = "", $quantity = "", $date = "", $schedule = "", $seats = "", $subtotal = "", $foodtotal = "", $total = ""){
				$this->userId = $userId;
				$this->movieId = $movieId;
				$this->cinemaId = $cinemaId;
				$this->quantity = $quantity;
				$this->date = $date;
				$this->schedule = $schedule;
				$this->seats = $seats;
				$this->subtotal = $subtotal;
				$this->foodtotal = $foodtotal;
				$this->total = $total;
				$this->archive = 1;
				
			}

			function addTicket($connection){
				$query = "insert into tickets
				 (userId, movieId, cinemaId, quantity, date, schedule, seats, subtotal, foodtotal, total, archive) values ('$this->userId', '$this->movieId', '$this->cinemaId', '$this->quantity', '$this->date', '$this->schedule', '$this->seats', '$this->subtotal', '$this->foodtotal', '$this->total', '$this->archive');";
				$connection->query($query) or die($connection->error);
			}

			function editTicket($connection, $ticketId){
				$query = "update tickets
				 set userId = '$this->userId', movieId = '$this->movieId', cinemaId = '$this->cinemaId', quantity = '$this->quantity', date = '$this->date', schedule = '$this->schedule', seats = '$this->seats', subtotal = '$this->subtotal', foodtotal = '$this->foodtotal', total = '$this->total', archive = '$this->archive' where ticketId = $ticketId;";
				return $connection->query($query) or die($connection->error);
			}

			function viewTicket($connection){
    			$query = "select tickets.ticketId, concat(first_name, ' ', last_name) as user_name, movies.title, tickets.quantity, tickets.date, tickets.schedule, tickets.archive, tickets.total
					from tickets
					inner join users on tickets.userId = users.userId
					inner join movies on tickets.movieId = movies.movieId
					order by ticketId desc;";

   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}

			function getMovieById($connection, $movieId) {
			    $query = "SELECT movies.title, movies.poster, movies.rating, movies.duration, movies.status, movies.archive, cinemas.start_date, cinemas.end_date, cinemas.ticket_price, cinemas.cinemaId
			        FROM movies 
			        INNER JOIN cinemas ON movies.movieId = cinemas.movieId 
			        WHERE movies.movieId = '$movieId'
					LIMIT 1;";
			              
			    $result = $connection->query($query) or die($connection->error);
			    if (!$result) {
			        echo "Error: " . $connection->error;
			    }
			    return $result;
			}

			function getUserTicketById($connection, $userId) {
			    $query = "SELECT CONCAT(first_name, ' ', last_name) AS user_name, users.email, cinemas.name AS cinemaName, movies.title, movies.poster, tickets.quantity, tickets.date, tickets.schedule, tickets.seats, tickets.archive
					FROM tickets
					INNER JOIN users ON tickets.userId = users.userId
					INNER JOIN cinemas ON tickets.cinemaId = cinemas.cinemaId
					INNER JOIN movies ON tickets.movieId = movies.movieId
					WHERE users.userId = '$userId';";
			              
			    $result = $connection->query($query) or die($connection->error);
			    if (!$result) {
			        echo "Error: " . $connection->error;
			    }
			    return $result;
			}


			function archiveTicket($connection, $ticketId){
			    $query = "UPDATE tickets
			     SET archive = '0' WHERE ticketId = '$ticketId';";
			    if ($connection->query($query) === TRUE) {
			        echo '<script>alert("Record updated successfully");</script>';
			    } else {
					
			        echo '<script>alert("Error deleting record: ' . $connection->error . '");</script>';
			    }
			}

			function seatsTransaction($connection, $ticketId, $seats){
				foreach($seats as $seat){
					$query = "INSERT INTO seats_transaction(ticketId, seat) VALUES('$ticketId', '$seat');";
					$connection->query($query) or die($connection->error);
				}
			}

			function buyTicket($connection){
				$query = "INSERT INTO tickets(userId, movieId, cinemaId, quantity, date, schedule, archive) 
				VALUES ('$this->userId', '$this->movieId', '$this->cinemaId', '$this->quantity', '$this->date', '$this->schedule', '$this->archive');";
				$connection->query($query) or die($connection->error);
			}

			function viewTakenSeats($connection,$cinemaId, $date, $schedule){
    			$query = "SELECT seat FROM view_seats_taken WHERE cinemaId = '$cinemaId' AND date = '$date' AND schedule = '$schedule'";

   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}

			function viewIndivSeats($connection,$cinemaId, $date, $schedule){
    			$query = "SELECT  count(seat) as 'seat' FROM view_seats_taken WHERE cinemaId = '$cinemaId' AND date = '$date' AND schedule = '$schedule'";

   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}


			

		}



	// $obj = new Tickets("5", "50", "3", "40", "2023-05-07", "7:30", "seats", "100", "300", "400");
	// $obj->addTicket($connection);
	//$obj->editTicket($connection, 1);
	//$obj->archiveTicket($connection, 2);

	
?>

