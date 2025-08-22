<?php 
  require '../../../classes/users.php';
  if(!isset($_SESSION)){
    session_start();
  }
  /* $sessionId = session_id();
  echo "<div id='session id'>$sessionId</div>"; */
/*   $userID = $_SESSION['adminID'];
  $user = new Users();
  $users = $user->viewIndivUser($connection, $userID);
  $row = $users->fetch_assoc() */
?>

<div id="sidebarMenu">
    <ul class="sidebarMenuInner">
      <li class="vertical-center no-hover">
        <div id="admin-img" style="background-image: url(<?php echo $row['profile_picture'] ?>);"></div>
        <!-- <img id="admin-img" src="../../../resources/icons/user-login-white.png" alt=""> -->
        <?php echo $row['first_name'] . " " . $row['last_name'] ?>
        <span><?php echo $row['email'] ?></span>
      </li>
      <a href="">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/overview-white.png" alt="">
          Overview
      </li></a>
      <a href="../tickets/tickets.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/tickets-white.png" alt="">
          Tickets
      </li></a>
      <a href="../cinemas/cinemas.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/cinema-white.png" alt="">
          Cinemas
      </li></a>
      <a href="../movies/movie.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/movie-white.png" alt="">
          Movies
      </li></a>
      <a href="../promo_slider/promo_slider.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/promo-slider.png" alt="">
          Promo Slider
      </li></a>
      <a href="../foods/foods.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/foods.png" alt="">
          Foods
      </li></a>
      <a href="../reviews/reviews.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/review-white.png" alt="">
          Reviews
      </li></a>
      <a href="../users/users.php">
        <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons/user-white.png" alt="">
          Users
      </li></a>
      
      <a class="logout" href="../login/logout.php">
      <li class="sidenav-list">
          <img class="icon" src="../../../resources/icons///logout-white.png" alt="">
          Logout
      </li></a>
    </ul>
</div>