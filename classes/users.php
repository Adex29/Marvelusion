<?php

            //require '../../Marvelusion/database/ConnectDB.php';
            //$connection = connect();

	class Users{

		private $first_name;
		private $last_name;
		private $email;
		private $password;
		private $phone;
		private $profile_picture;
		private $archive;
		private $access;
			
		function __construct($first_name = "", $last_name = "", $email = "", $password = "", $phone = "", $access="", $profile_picture = ""){
			$this->first_name = $first_name;
			$this->last_name = $last_name;
			$this->email = $email;
			$this->password = $password;
			$this->phone = $phone;
			$this->profile_picture = $profile_picture;
			$this->archive = 1;
			$this->access = $access;
		}

		function addUser($connection){
			$query = "insert into users (first_name, last_name, email, password, phone, profile_picture, archive, access) values ('$this->first_name', '$this->last_name', '$this->email', '$this->password', '$this->phone', NULLIF('$this->profile_picture', ''), '$this->archive', '$this->access');";
			$connection->query($query) or die($connection->error);
		}

		function editUser($connection, $userId){
			$query = "update users set first_name = '$this->first_name', last_name = '$this->last_name', email = '$this->email', password = '$this->password', phone = '$this->phone', profile_picture = '$this->profile_picture', archive = '$this->archive', access = '$this->access' where userId = $userId;";
				$connection->query($query) or die($connection->error);
		}

		function viewUser($connection){
    		$query = "select * from users order by userId desc;";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function viewIndivUser($connection, $userId){
    		$query = "select * from users where userId = $userId;";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			echo "Error: " . $connection->error;
    		}
    		return $result;
		}

		function loginUser($connection, $email , $password){
    		$query = "select * from users where email  = '$email ' and password = '$password';";
   			$result = $connection->query($query) or die($connection->error);
   			if (!$result) {
       			return $connection->error;
    		}
    		return $result;
		}

		function archiveUser($connection, $userId){
			$query = "UPDATE users SET archive = '0' WHERE userId = '$userId';";
			if ($connection->query($query) === TRUE) {
			    echo '<script>alert("Record updated successfully");</script>';
			} else {
					
			    echo '<script>alert("Error deleting record:  . $connection->error");</script>';
			}
		}

	}

	//$obj = new Users("Jay-ar", "Baniqued", "jayarbaniqued@gmail.com", "Dexd", "09510728003", "1111");
	//$obj->editUser($connection, 3);
	//$result = $obj->loginUser($connection, "jayarbaniqued@gmail.com", "Dexd");
	//$num_result = $result->num_rows;
	//echo $num_result;
?>