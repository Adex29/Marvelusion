 <?php
   require_once('../../../classes/promos.php');
   require_once('../../../database/ConnectDB.php');
   $connection = connect();
   
   echo" <div class='swiper-container container1'>
   <div class='swiper-wrapper'>";

   $promo = new Promos();
   $promos = $promo->viewPromo($connection);
    while ($row = $promos->fetch_assoc()) {
       if($row['archive']){
          if($row['isActive']){
            echo"
              <div class='swiper-slide slide1'>
              <div class='slide-inner' style='background-image:url({$row['image']})'></div>
              </div>
            ";
          }
       }
   }
   echo" </div>
            <div class='swiper-button-next swiper-button-white'></div>
            <div class='swiper-button-prev swiper-button-white'></div>
          </div>";
  ?>

