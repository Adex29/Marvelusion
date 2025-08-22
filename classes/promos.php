<?php
	

 	// 	require '../../Marvelusion/database/ConnectDB.php';
       // $connection = connect();

		class Promos{

			private $name;
			private $image;
			private $archive;

			
			function __construct($name = "", $image = ""){
				$this->name = $name;
				$this->image = $image;
				$this->archive = 1;
				
			}

			function addPromo($connection){
				$query = "insert into promos (name, image, archive) values ('$this->name', '$this->image', '$this->archive');";
				$connection->query($query) or die($connection->error);
			}

			function editPromo($connection, $promoId){
				$query = "update promos set name = '$this->name', image = '$this->image' , archive = '$this->archive' where promoId = $promoId;";
				return $connection->query($query) or die($connection->error);
			}

			function viewPromo($connection){
    			$query = "select * from promos order by promoId desc;";
   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}

			function viewIndivPromo($connection, $promoId){
    			$query = "select * from promos where promoId = $promoId;";
   				$result = $connection->query($query) or die($connection->error);
   				if (!$result) {
       				echo "Error: " . $connection->error;
    			}
    			return $result;
			}


			function archivePromo($connection, $promoId){
			    $query = "UPDATE promos SET archive = '0' WHERE promoId = '$promoId';";
			    if ($connection->query($query) === TRUE) {
			        echo '<script>alert("Record updated successfully");</script>';
			    } else {
					
			        echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			    }
			}

			function activatePromo($connection, $promoId){
			    $query = "UPDATE promos SET isActive = '1' WHERE promoId = '$promoId';";
			    if ($connection->query($query) === TRUE) {
			        echo '<script>alert("Record updated successfully");</script>';
			    } else {
					
			        echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			    }
			}

			function deactivatePromo($connection, $promoId){
			    $query = "UPDATE promos SET isActive = '0' WHERE promoId = '$promoId';";
			    if ($connection->query($query) === TRUE) {
			        echo '<script>alert("Record updated successfully");</script>';
			    } else {
					
			        echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			    }
			}

		}



	//$obj = new Promos("TKAAAA", 4);
	//$obj->addPromo($connection);
	//$obj->editPromo($connection, 1);
	//$obj->archivePromo($connection, 2);

	
?>
