<?php 
  if(!isset($_SESSION)){
    session_start();
  }
  if(!isset($_SESSION['adminID'])){
    header('location:../login/login.php');
  }  

  require '../../../classes/cinemas.php';
  require '../../../classes/movies.php';
  require '../../../database/ConnectDB.php';
  $connection = connect();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinemas</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../sidebarMenu.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="container">
  <div class="header"><img src="../../../resources/logo/logo-full-red.png" alt=""> &nbsp;&nbsp;| Admin Panel</div>
  <input type="checkbox" class="openSidebarMenu" id="openSidebarMenu" checked>
  <label for="openSidebarMenu" class="sidebarIconToggle">
    <div class="spinner diagonal part-1"></div>
    <div class="spinner horizontal"></div>
    <div class="spinner diagonal part-2"></div>
  </label>
  <?php include '../sidebarMenu.php'; ?>
  <div id='dashboard-content' class="spacer">
    <!-- Table -->
    <?php require_once('CRUD.php')?>
  </div>
</div>
<?php require_once('modals.php')?>
</body>
<script src="../sidebarMenu.js"></script>
<script src="script.js"></script>

</html>