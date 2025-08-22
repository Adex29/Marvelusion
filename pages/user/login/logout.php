<?php
	session_start();
	unset($_SESSION['user']);
	unset($_SESSION['userId']);
	unset($_SESSION['user_name']);
	unset($_SESSION['profile_picture']);
	header('location:../home/home.php');
?>