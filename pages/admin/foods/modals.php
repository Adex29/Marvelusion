<!-- Add Modal HTML -->
<div id="addFoodModal" class="modal-container">
  <div class="">
      <div class="">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Add Food</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="poster-container">
                <div class="poster">
                    <img id="img-preview-add" src="../../../resources/placeholders/food-placeholder.jpg" alt="">
                </div>
                <div class="upload-photo">
                  <span><input id="file-input-add" data-preview="img-preview-add" type="file" name="image" required></span>
                </div>
            </div>
            <div class="inputs-container">
                <div class="">
                    <label>Name</label>
                    <input type="text" class="" name="name" required>
                </div>
                <div class="">
                    <label>Price</label>
                    <input type="text" class="" name="price" required>
                </div>
                <div class="">
                    <label>Stock</label>
                    <input type="text" class="" name="stock" required>
                </div>       
            </div>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="add" class="btn-green" value="Add">
        </div>
      </form>

       <?php
            //  require '../../../database/ConnectDB.php';
      //      $connection = connect();

            if(isset($_POST['image'])){
                $image = $_POST['image'];
            }
             if(isset($_POST['name'])){
                $name = $_POST['name'];
            }
            if(isset($_POST['price'])){
                $price = $_POST['price'];
            }
            if(isset($_POST['stock'])){
                $stock = $_POST['stock'];
            }
            

            if(isset($_FILES['image'])){
                $img_name = $_FILES['image']['name'];
                $img_size = $_FILES['image']['size'];
                $tmp_name = $_FILES['image']['tmp_name'];
                $error = $_FILES['image']['error'];

                // Check for upload errors
                if ($error !== UPLOAD_ERR_OK) {
                    echo "Upload failed with error code " . $error;
                } else {
                    // Check file size limit
                    if ($img_size > 12500000) {
                        echo "File size exceeds limit";
                    } else {
                        // Check file extension
                        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                        $valid_ext = array('jpg', 'jpeg', 'png', 'gif');
                        if (!in_array($ext, $valid_ext)) {
                            echo "Invalid file extension";
                        } else {
                            $image = "../../../resources/images/food/$img_name";
                            move_uploaded_file($tmp_name, $image);
                        }
                    }
                }
            }

             if(isset($_POST['add'])){
                $food = new Foods($name, $price, $stock, $image);
                $food->addFood($connection);
                echo "<meta http-equiv='refresh' content='0;url=foods.php'>";
                $connection->close();
                exit();
            }
        ?>

    </div>
  </div>
</div>

<!-- Edit Modal HTML -->
<div id="editFoodModal" class="modal-container">
<div class="">
      <div class="">
        <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Edit Food</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div id="edit-modal-body" class="modal-body">
            
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="edit" class="btn-yellow" value="Update">
        </div>
      </form>


       <?php
                if(isset($_POST['foodId'])){
                    $foodId = $_POST['foodId'];
                }
                
                if(isset($_POST['edit'])){
                $food = new Foods($name, $price, $stock, $image);
                $food->editFood($connection, $foodId);
                echo "<meta http-equiv='refresh' content='0;url=foods.php'>";
                $connection->close();
                exit();
                }

        ?>

    </div>
  </div>
</div>

<!-- Delete Modal HTML -->
<div id="deleteFoodModal" class="modal-container">
  <div class="">
    <div class="">
      <form action="" method="get">
        <div class="modal-header">
          <h4 class="">Delete Food</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div id="delete-modal-body" class="modal-body">
          <p>Are you sure you want to delete this food?</p>
          <p class="text-warning"><small>This action cannot be undone.</small></p>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input id="delete" type="submit" name="delete" class="btn-red" value="Delete">
        </div>
      </form>


        <?php
            if(isset($_POST['foodID'])){
                $foodId = $_POST['foodID'];

                if(isset($_POST['delete'])){
                    $food = new Foods();
                    $food->archiveFood($connection, $foodId);
                    echo "<meta http-equiv='refresh' content='0;url=foods.php'>";

                    exit();
                }
            }
        ?>



      
    </div>
  </div>
</div>

<!-- Page Mask -->
<div id="page-mask" class="transition"></div>