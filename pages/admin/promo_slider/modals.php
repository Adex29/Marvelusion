<!-- Add Modal HTML -->
<div id="addPromoModal" class="modal-container">
  <div class="">
      <div class="">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Add Promo Slider</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="poster-container">
                <div class="poster">
                    <img id="img-preview-add" src="../../../resources/placeholders/promo-slider-placeholder.jpg" alt="">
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
            </div>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="add" class="btn-green" value="Add">
        </div>
      </form>

      <?php
            //  require '../../../database/ConnectDB.php';
            $connection = connect();
            
            if(isset($_POST['name'])){
                $name = $_POST['name'];
            }
            if(isset($_POST['image'])){
                $image = $_POST['image'];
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
                            $image = "../../../resources/images/promo_slider/$img_name";
                            move_uploaded_file($tmp_name, $image);
                        }
                    }
                }
            }

             if(isset($_POST['add'])){
                $promo = new Promos("$name", "$image");
                $promo->addPromo($connection);
                echo "<meta http-equiv='refresh' content='0;url=promo_slider.php'>";
                $connection->close();
                exit();
            }
        ?>


    </div>
  </div>
</div>

<!-- Edit Modal HTML -->
<div id="editPromoModal" class="modal-container">
<div class="">
      <div class="">
        <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Edit Promo Slider</h4>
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
            if(isset($_POST['edit'])){
                if(isset($_POST['promoId'])){
                    $promoId = $_POST['promoId'];
                }
                
                $promos = new Promos($name, $image);
                $promos->editPromo($connection, $promoId);
                echo "<meta http-equiv='refresh' content='1;url=promo_slider.php'>";
                $connection->close();
                exit();
            } 
        ?>
    </div>
  </div>
</div>

<!-- Delete Modal HTML -->
<div id="deletePromoModal" class="modal-container">
  <div class="">
    <div class="">
      <form action="" method="get">
        <div class="modal-header">
          <h4 class="">Delete Promo Slider</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div id="delete-modal-body" class="modal-body">
          <p>Are you sure you want to delete this promo slider?</p>
          <p class="text-warning"><small>This action cannot be undone.</small></p>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input id="delete" type="submit" name="delete" class="btn-red" value="Delete">
        </div>
      </form>

      
    </div>
  </div>
</div>

<!-- Page Mask -->
<div id="page-mask" class="transition"></div>