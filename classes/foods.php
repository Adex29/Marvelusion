<?php

            // require '../../Marvelusion/database/ConnectDB.php';
            // $connection = connect();

	class Foods{

		private $name;
		private $price;
		private $stock;
		private $image;
		private $archive;
			
		function __construct($name = "", $price = "", $stock = "", $image = ""){
			$this->name = $name;
			$this->price = $price;
			$this->stock = $stock;
			$this->image = $image;
			$this->archive = 1;
		}

		function addFood($connection){
			$query = "insert into foods (name, price, stock, image, archive) values ('$this->name', '$this->price', '$this->stock', '$this->image', '$this->archive');";
			$connection->query($query) or die($connection->error);
		}

		function editFood($connection, $foodId){
			$query = "update foods set name = '$this->name', price = '$this->price', stock = '$this->stock', image = '$this->image', archive = '$this->archive' where foodId = $foodId;";
				$connection->query($query) or die($connection->error);
		}

		function viewFood($connection){
    		$query = "select * from foods order by foodId desc;";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function viewIndivFood($connection, $foodId){
    		$query = "select * from foods where foodId = $foodId;";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function archiveFood($connection, $foodId){
			$query = "UPDATE foods SET archive = '0' WHERE foodId = '$foodId';";
			if ($connection->query($query) === TRUE) {
			    echo '<script>alert("Record updated successfully");</script>';
			} else {
					
			    echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

		function activate($connection, $foodId){
			$query = "UPDATE foods SET isActive = '1' WHERE foodId = '$foodId';";
			if ($connection->query($query) === TRUE) {
				echo '<script>alert("Record updated successfully");</script>';
			} else {
				
				echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

		function deactivate($connection, $foodId){
			$query = "UPDATE foods SET isActive = '0' WHERE foodId = '$foodId';";
			if ($connection->query($query) === TRUE) {
				echo '<script>alert("Record updated successfully");</script>';
			} else {
				
				echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

	}

	//$obj = new Foods("me", "0", "0", ",fjdhlsdgflksdhflskdugflzdjvbldhfghskfdndfg");
	//$obj->addFood($connection);
	//$obj->editFood($connection, 2);
	//$obj->archiveFood($connection, 3);
	//$result = $obj->loginUser($connection, "jayarbaniqued@gmail.com", "Dexd");
	//$num_result = $result->num_rows;
	//echo $num_result;
?>