<?php
    require '../../../classes/foods.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $foodID = $_POST['foodID'];
    $food = new Foods();
    $foods = $food->viewIndivFood($connection, $foodID);
    while($row = $foods->fetch_assoc()){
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
                </div>
                <div class="">
                    <label>Price</label>
                    <input type="text" class="" name="price" value="<?php echo $row['price'] ?>" required>
                </div>
                <div class="">
                    <label>Stock</label>
                    <input type="text" class="" name="stock" value="<?php echo $row['stock'] ?>" required>
                </div>       
            </div>
 
<?php } ?>