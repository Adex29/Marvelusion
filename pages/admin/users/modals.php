<!-- Add Modal HTML -->
<div id="addUserModal" class="modal-container">
  <div class="">
      <div class="">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Add User</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="poster-container">
                <div class="poster">
                    <img id="img-preview-add" src="../../../resources/placeholders/user-placeholder.jpg" alt="">
                </div>
                <div class="upload-photo">
                  <span><input id="file-input-add" data-preview="img-preview-add" type="file" name="image" required></span>
                </div>
            </div>
            <div class="inputs-container">
                <div class="">
                    <label>First Name</label>
                    <input type="text" class="" name="fname" required>
                </div>
                <div class="">
                    <label>Last Name</label>
                    <input type="text" class="" name="lname" required>
                </div>
                <div class="">
                    <label>Email</label>
                    <input type="email" class="" name="email" required>
                </div>
                <div class="">
                    <label>Phone</label>
                    <input type="text" class="" name="phone" required>
                </div>
                <div class="">
                    <label>Role</label>
                    <select name="role">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="">
                    <label>Password</label>
                    <input type="password" class="" name="password" required>
                </div>            
            </div>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="add" class="btn-green" value="Add">
        </div>
      </form>
 <?php

            $connection = connect();
            $userId = "";
            if(isset($_POST['fname'])){
                $fname = $_POST['fname'];
            }
            if(isset($_POST['lname'])){
                $lname = $_POST['lname'];
            }
            if(isset($_POST['email'])){
                $email = $_POST['email'];
            }
            if(isset($_POST['phone'])){
                $phone = $_POST['phone'];
            }
            if(isset($_POST['role'])){
                $role = $_POST['role'];
            }
            if(isset($_POST['password'])){
                $password = $_POST['password'];
            }
            if(isset($_POST['profile_picture'])){
                $profile_picture = $_POST['profile_picture'];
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
                            $profile_picture = "../../../resources/user-picture/$img_name";
                            move_uploaded_file($tmp_name, $profile_picture);
                        }
                    }
                }
            }

            

            if(isset($_POST['add'])){
                $user = new Users($fname, $lname, $email, $password, $phone, $role, $profile_picture);
                $user->addUser($connection);
                echo "<meta http-equiv='refresh' content='0;url=users.php'>";
                exit();
            }
        ?>


    </div>
  </div>
</div>

<!-- Edit Modal HTML -->
<div id="editUserModal" class="modal-container">
<div class="">
      <div class="">
        <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Edit User</h4>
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
                if(isset($_POST['userId'])){
                    $userId = $_POST['userId'];
                }
                
                $user = new Users($fname, $lname, $email, $password, $phone, $role, $profile_picture);
                $user->editUser($connection, $userId);
                echo "<meta http-equiv='refresh' content='0;url=users.php'>";
                exit();
            } 
        ?>

    </div>
  </div>
</div>

<!-- Delete Modal HTML -->
<div id="deleteUserModal" class="modal-container">
  <div class="">
    <div class="">
      <form action="" method="get">
        <div class="modal-header">
          <h4 class="">Delete User</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div id="delete-modal-body" class="modal-body">
          <p>Are you sure you want to delete this user?</p>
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