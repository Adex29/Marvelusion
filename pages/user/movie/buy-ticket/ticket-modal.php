<?php
    
    if(!isset($_SESSION)){
        session_start();
    }

    require'../../../classes/tickets.php';
    require'../../../classes/foods.php';
    $connection = connect();

     if(isset($_SESSION['user'])){

     	$movieId = $_GET['movieid'];
		$cinemaId = $_GET['cinemaid'];
     	$userId = $_SESSION['userId'];
     	
     	$ticket = new Tickets();
     	$tickets = $ticket->getMovieById($connection, $movieId);

     	while($row = $tickets->fetch_assoc()){
     		echo"
		     	<div id='ticket-modal' data-cinema-id='$cinemaId' class='ticket-container modal2'>
				<button type='button' class='close'>&times;</button>
				<div class='movie-selected'>
					<div class='movie-poster'>
						<img src='{$row['poster']}' alt=''>
						<!-- <img src='../../../../resources/images/movie_poster/1.jpeg' alt='> -->
					</div>
					<h1>{$row['title']}</h1>
						<h3 class='ticket'>{$row['rating']} | {$row['duration']}</h3>
						<h2 id='rate'>{$row['ticket_price']}</h2>
				</div>
				<form action='' method='post' onsubmit='return redirectToNewPage();'>
					<div class='details-slider'>
						<div id='ticket-page-1' class='movie-details2'>
							<div class='date-time'>
								<div class='date'>
									<label for='date'>SELECT DATE: </label>
									<input id='date'  type='date' name='date' min='{$row['start_date']}' max='{$row['end_date']}' name='date' required>
								</div>
								<h5 class='ticket'>SELECT SCHEDULE</h5>
								<div class='time'>
									<input type='radio' id='time-1' name='schedule' value='1:00' name='schedule' required>
									<label for='time-1'>1:00 PM</label>

									<input type='radio' id='time-2' name='schedule' value='3:40' name='schedule' required>
									<label for='time-2'>3:40 PM</label>

									<input type='radio' id='time-3' name='schedule' value='6:20' name='schedule' required>
									<label for='time-3'>6:20 PM</label>

									<input type='radio' id='time-4' name='schedule' value='9:00' name='schedule' required>
									<label for='time-4'>9:00 PM</label>
								</div>
							</div>
							<div class='seating'>
								<div class='legend'>
									<ul>
										<li>Available</li>
										<li>Taken</li>
									</ul>
								</div>
								<h5 class='ticket'>SELECT YOUR SEATS</h5>
								<div id='seats-container' class='seats'>
		     	";

		    	 /* $columns = 9;
				$rows = 9;
				$letter = 'A';

				$ticket = new Tickets();
				$takenSeats = $ticket->viewTakenSeats($connection, $cinemaId, $date, $schedule);

				for ($i = 1; $i <= $rows; $i++) {
					for ($j = 1; $j <= $columns; $j++) {
						echo "<div data-seat-id=".$letter.$j."' class='seat'>".$letter.$j."</div>";
					}
					$letter++;
				}  */

				echo "
				</div>
				<input type='hidden' name='seats' id='seats' value=''>
								<div class='screen'>screen</div>
							</div>
						</div>
						<!-- Foods -->
						<div id='ticket-page-2' class='movie-details2 opacity0'>
							<h4 class='header'>SELECT FOODS: </h4>
							<div class='foods'>
								<!-- Food -->
					";

					$food = new Foods();
           			$foods = $food->viewFood($connection);

           			while($row = $foods->fetch_assoc()){
           				 if($row['archive'] == 1){
           				 	if($row['isActive'] == 1){
		           				echo "
		           					<div class='food'>
											<div class='food-image'>
												<img src='{$row['image']}' alt=''>
											</div>
											<div class='food-details'>
												<h3 class='food-name'>{$row['name']}</h3>
												<h3 class='food-price'>{$row['price']}</h3>
												<div id='1' class='number-input-container'>
													<input type='button' class='button-decrement' value='-'>
													<!-- <button class='button-decrement'></button> -->
													<div class='number-input'>
														<input type='number' name='{$row['name']}' min='0' max='{$row['stock']}' value='0'/>
													</div>
													<input type='button' class='button-increment' value='+'>
													<!-- <button class='button-increment'></button> -->
												</div>
											</div>
										</div>
		           					";
		           				}
		           			}
           				}

								

           				echo "

							</div>
						</div>
					</div>
					<div class='footer'>
						<h2 id='total'>0</h2>
						<span>Total</span>
						<div class='btn-navigation'>
							<input type='button' id='btn-back' class='btn-unset' value='Back'>
							<span id='btn-span'>	
								<input type='button' id='btn-next' class='btn-unset' value='Next' onclick='buyTicket()'>
								<input type='submit' id='btn-checkout' class='btn-unset' name='submit' value='Checkout'>
							</span>
						</div>
					</div>
				</form>
			</div>
				";

            if(isset($_POST['date'])){
                $date = $_POST['date'];
            }
            if(isset($_POST['schedule'])){
                $schedule = $_POST['schedule'];
            }
            if(isset($_POST['seats'])){
                $seats = $_POST['seats'];
            }
            if(isset($_POST['submit'])){
				

				$seatsArr = explode(",", $seats);
				foreach($seatsArr as &$value) {
					$value = str_replace("'", "", $value);
					$value = str_replace(" ", "", $value);
				}
				$quantity = count($seatsArr);

				$ticket = new Tickets($userId, $movieId, $cinemaId, $quantity, $date, $schedule);
				
				$ticket->buyTicket($connection);
				$ticketId = mysqli_insert_id($connection);
				$ticket->seatsTransaction($connection, $ticketId, $seatsArr);

				echo "<meta http-equiv='refresh' content='0;url=overview.php'>";
				$test = json_encode($seatsArr);
				echo '<script>console.log("this is test '.$test.'")</script>';

				header('location: overview.php');

			}

     	
     	}

     }else{
		$current_url = 'http' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		echo 	'<div class="add-review-container">
					<div class="stars">
						<div>
							<h4>Please Log-in to buy a Ticket</h4>
							<a href="../login/login.php?url='. $current_url . '"><input type="button" class="btn-login" value="Login"></a>
						</div>
					</div>
				</div>
				<div class="mask"></div>
				';

     }
?>



