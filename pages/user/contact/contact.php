<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../navbar.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../navbar.php'?>
<div id="contact">
  <h1 class="section-header">Contact</h1>
  <div class="contact-wrapper">
  <!-- Left contact page --> 
    <form id="contact-form" method="post">
        <div class="input-container">
            <input type="text" class="form-control" id="name" placeholder="NAME" name="name" value="" required>
            <input type="email" class="form-control" id="email" placeholder="EMAIL" name="email" value="" required>
            <textarea class="form-control" rows="10" placeholder="MESSAGE" name="message" required></textarea>
            <input type="submit" value="SEND" name="send">
        </div>
    </form>

    <?php
      require '../../../database/ConnectDB.php';
      $connection = connect();

      if(isset($_POST['name'])){
        $name = $_POST['name'];
      }
      if(isset($_POST['email'])){
        $email = $_POST['email'];
      }
      if(isset($_POST['message'])){
        $message = $_POST['message'];
      }

      if(isset($_POST['send'])){
        $query = "insert into messages(name, email, message, archive) values ('$name', '$email', '$message', '1')";
        $connection->query($query) or die($connection->error);
        $connection->close();
        exit();
      }


    ?>
    
  <!-- Left contact page --> 
      <div class="direct-contact-container">
        <ul class="contact-list">
          <li class="list-item"><img src="../../../resources/icons/location.png" alt="" width="30px"><span class="contact-text place">San Jose City, Nueva Ecija</span></li>
          <li class="list-item"><img src="../../../resources/icons/phone.png" alt="" width="30px"><span class="contact-text phone"><a href="tel:+639123456789" title="Give me a call">+(63) 912 345 6789</a></span></li>
          <li class="list-item"><img src="../../../resources/icons/email.png" alt="" width="30px"><span class="contact-text gmail"><a href="mailto:marvelusion@gmail.com" title="Send me an email">marvelusion@gmail.com</a></span></li>
        </ul>
        <hr>
        <ul class="social-media-list">
          <li>
            <a href="#" target="_blank" class="contact-icon">
                <img src="../../../resources/icons/soc-med/facebook.png" alt="">
            </a>
          </li>
          <li>
            <a href="#" target="_blank" class="contact-icon">
                <img src="../../../resources/icons/soc-med/instagram.png" alt="">
            </a>
          </li>
          <li>
            <a href="#" target="_blank" class="contact-icon">
                <img src="../../../resources/icons/soc-med/twitter.png" alt="">
            </a>
          </li>
        </ul>
        <hr>
  </div>
</div>  
</body>
<script src="../navbar.js"></script>
<script src="script.js"></script>
</html>