<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../add.css">
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
<div id="container">
  <div class="header"></div>
  <input type="checkbox" class="openSidebarMenu" id="openSidebarMenu" checked>
  <label for="openSidebarMenu" class="sidebarIconToggle">
    <div class="spinner diagonal part-1"></div>
    <div class="spinner horizontal"></div>
    <div class="spinner diagonal part-2"></div>
  </label>
  <div id="sidebarMenu">
    <ul class="sidebarMenuInner">
      <li class="vertical-center no-hover">
        <img id="admin-img" src="../../logo/user-white.png" alt="">
        Jeremiah de Bien 
        <span>debien.jeremiah@clsu2.edu.ph</span>
      </li>
      <li class="sidenav-list"><img class="icon" src="../../icons/overview-white.png" alt=""><a href="">Overview</a></li>
      <li class="sidenav-list"><img class="icon" src="../../icons/tickets-white.png" alt=""><a href="">Manage Tickets</a></li>
      <li class="sidenav-list"><img class="icon" src="../../icons/movie-white.png" alt=""><a href="">Manage Movies</a></li>
      <li class="sidenav-list"><img class="icon" src="../../icons/review-white.png" alt=""><a href="">Manage Reviews</a></li>
      <li class="sidenav-list"><img class="icon" src="../../icons/user-white.png" alt=""><a href="">Manage users</a></li>
    </ul>
  </div>
  <div id='dashboard' class="">
    <div id="dashboard-content" class="spacer">
      <!-- Table -->
      <?php require_once('CRUD.php')?>
    </div>
  </div>
</div>
<?php require_once('modals.php')?>
</body>
<script src="../add.js"></script>
<script src="script.js"></script>

</html>