<?php
class Contacts{

    private $name;
    private $email;
    private $message;
    private $archive;
        
    function __construct($name = "", $email = "", $message = "", $archive = 1){
        $this->name = $name;
        $this->email = $email;
        $this->message = $message;
        $this->archive = $archive;
    }

    function addContact($connection){
        $query = "insert into messages (name, email, message, archive) values ('$this->name', '$this->email', '$this->message', '$this->archive')";
        $connection->query($query) or die($connection->error);
    }

    function archiveContact($connection, $contactId){
        $query = "UPDATE messages SET archive = '0' WHERE contactId = '$contactId';";
        if ($connection->query($query) === TRUE) {
            echo '<script>alert("Record updated successfully");</script>';
        } else {
            echo '<script>alert("Error deleting record:  . $connection->error");</script>';
        }
    }

    function viewContact($connection){
        $query = "SELECT * from messages";
           $result = $connection->query($query) or die($connection->error);
           if (!$result) {
               echo "Error: " . $connection->error;
        }
        return $result;
    }
}

?>