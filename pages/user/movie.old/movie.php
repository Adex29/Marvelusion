<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../navbar.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../navbar.php'?>
  <!-- NOW SHOWING -->
    <?php include 'now-showing.php'?>

  <!-- Coming Soon -->
  <div id="coming-soon">
    <h2 class="division-title">COMING SOON</h2>
    <main class="page-content">
    <!-- Cards -->
    <?php
        include 'upcoming.php';
        include 'upcoming.php';
        include 'upcoming.php';
        include 'upcoming.php';
        include 'upcoming.php';
    ?>
  </div>

  
    
</body>
<script src="../navbar.js"></script>
<script src="script.js"></script>
</html>