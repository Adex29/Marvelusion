<?php
    require '../../../classes/promos.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $promoID = $_POST['promoID'];
    $promo = new Promos();
    $promos = $promo->viewIndivPromo($connection, $promoID);
    while($row = $promos->fetch_assoc()){


?>

            <div class="poster-container">
                <div class="poster">
                    <img id="img-preview-edit" src="<?php echo $row['image'] ?>" alt="">
                </div>
                <div class="upload-photo">
                  <span><input id="file-input-edit" data-preview="img-preview-edit" type="file" name="image"></span>
                </div>
            </div>
            <div class="inputs-container">
                <div class="">
                    <label>Name</label>
                    <input type="text" class="" name="name" value="<?php echo $row['name'] ?>" required>
                    <input type="hidden" name="promoId" value="<?php echo $promoID ?>">
                    <input type="hidden" name="image" value="<?php echo $row['image'] ?>">
                </div>      
            </div>
       
 
<?php  }?>