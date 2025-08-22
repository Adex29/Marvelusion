<?php

            //require '../../Marvelusion/database/ConnectDB.php';
            //$connection = connect();

	class Reviews{

		private $userid;
		private $subject;
		private $rating;
		private $archive;
			
		function __construct($userid = "", $subject = "", $rating = ""){
			$this->userid = $userid;
			$this->subject = $subject;
			$this->rating = $rating;
			$this->archive = 1;
		}

		function addReview($connection){
			$query = "insert into reviews (userid, subject, rating, date, archive) values ('$this->userid', '$this->subject', '$this->rating', LOCALTIME(), '$this->archive');";
			$connection->query($query) or die($connection->error);
		}

		function approveReview($connection, $reviewId){
			$query = "update reviews set dateApproved = LOCALTIME() where reviewId = $reviewId;";
			$connection->query($query) or die($connection->error);
		}

		function viewReviewAdmin($connection){
    		$query = "select * from reviews order by reviewId desc;";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function viewReviewUser($connection){
    		$query = "SELECT 
	            CONCAT(first_name, ' ', last_name) AS name, 
	            users.profile_picture, 
	            reviews.rating, 
	            reviews.archive,
	            reviews.subject, 
	            reviews.dateApproved,
				reviews.reviewId,
				reviews.isActive
	          	FROM 
	            users 
	          	INNER JOIN 
	            reviews 
	          	ON 
	            users.userId = reviews.userId 
	          	ORDER BY 
	            reviewId DESC";


   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function archiveReview($connection, $reviewId){
			$query = "UPDATE reviews SET archive = '0' WHERE reviewId = '$reviewId';";
			if ($connection->query($query) === TRUE) {
			    echo '<script>alert("Record updated successfully");</script>';
			} else {
					
			    echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

		function activate($connection, $reviewId){
			$query = "UPDATE reviews SET isActive = '1' WHERE reviewId = '$reviewId';";
			if ($connection->query($query) === TRUE) {
				echo '<script>alert("Record updated successfully");</script>';
			} else {
				
				echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

		function deactivate($connection, $reviewId){
			$query = "UPDATE reviews SET isActive = '0' WHERE reviewId = '$reviewId';";
			if ($connection->query($query) === TRUE) {
				echo '<script>alert("Record updated successfully");</script>';
			} else {
				
				echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

	}

	//$obj = new Reviews(2, 2, 2);
	//$obj->addReview($connection);
	//$obj->approveReview($connection, 5);
	//$obj->archiveReview($connection, 5);
?>