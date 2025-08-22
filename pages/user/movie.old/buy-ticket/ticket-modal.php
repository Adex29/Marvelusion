<div id="ticket-modal" class="ticket-container modal2">
		<button type="button" class="close">&times;</button>
		<div class="movie-selected">
			<div class="movie-poster">
				<img src="../../../resources/images/movie_poster/1.jpeg" alt="">
				<!-- <img src="../../../../resources/images/movie_poster/1.jpeg" alt=""> -->
			</div>
			<h1>Avengers: Age of Ultron</h1>
				<h3 class="ticket">PG-13 | 2h 49min</h3>
				<h2 id="rate">300</h2>
		</div>
		<form>
			<div class="details-slider">
				<div id="ticket-page-1" class="movie-details2">
					<div class="date-time">
						<div class="date">
							<label for="date">SELECT DATE: </label>
							<input type="date" name="date" min="2023-04-25" max="2023-04-29" required>
						</div>
						<h5 class="ticket">SELECT SCHEDULE</h5>
						<div class="time">
							<input type="radio" id="time-1" name="schedule" value="1:00" required>
							<label for="time-1">1:00 PM</label>

							<input type="radio" id="time-2" name="schedule" value="3:40">
							<label for="time-2">3:40 PM</label>

							<input type="radio" id="time-3" name="schedule" value="6:20">
							<label for="time-3">6:20 PM</label>

							<input type="radio" id="time-4" name="schedule" value="9:00">
							<label for="time-4">9:00 PM</label>
						</div>
					</div>
					<div class="seating">
						<div class="legend">
							<ul>
								<li>Available</li>
								<li>Taken</li>
							</ul>
						</div>
						<h5 class="ticket">SELECT YOUR SEATS</h5>
						<div class="seats">
							<?php
								$columns = 9;
								$rows = 9;
								$letter = 'A';
								$seatID = 1;

								for ($i = 1; $i <= $rows; $i++) {
									for ($j = 1; $j <= $columns; $j++) {
										echo '<div data-seat-id="'.$seatID.'" class="seat">'.$letter.$j.'</div>';
										$seatID++;
									}
									$letter++;
								}
							?>
						</div>
						<div class="screen">screen</div>
					</div>
				</div>
				<!-- Foods -->
				<div id="ticket-page-2" class="movie-details2 opacity0">
					<h4 class="header">SELECT FOODS: </h4>
					<div class="foods">
						<!-- Food -->
						<div class="food">
							<div class="food-image">
								<img src="../../../resources/images/food/burger.png" alt="">
							</div>
							<div class="food-details">
								<h3 class="food-name">Burger</h3>
								<h3 class="food-price">85</h3>
								<div id="1" class="number-input-container">
									<input type="button" class="button-decrement" value="-">
									<!-- <button class="button-decrement"></button> -->
									<div class="number-input">
										<input type="number" min="0" value="0"/>
									</div>
									<input type="button" class="button-increment" value="+">
									<!-- <button class="button-increment"></button> -->
								</div>
							</div>
						</div>
						<div class="food">
							<div class="food-image">
								<img src="../../../resources/images/food/burger.png" alt="">
							</div>
							<div class="food-details">
								<h3 class="food-name">Burger</h3>
								<h3 class="food-price">85</h3>
								<div id="1" class="number-input-container">
									<input type="button" class="button-decrement" value="-">
									<!-- <button class="button-decrement"></button> -->
									<div class="number-input">
										<input type="number" min="0" value="0"/>
									</div>
									<input type="button" class="button-increment" value="+">
									<!-- <button class="button-increment"></button> -->
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="footer">
				<h2 id="total">0</h2>
				<span>Total</span>
				<div class="btn-navigation">
					<input type="button" id="btn-back" class="btn-unset" value="Back">
					<span id="btn-span">	
						<input type="button" id="btn-next" class="btn-unset" value="Next">
						<input type="submit" id="btn-checkout" class="btn-unset" value="Checkout">
					</span>
				</div>
			</div>
		</form>
	</div>