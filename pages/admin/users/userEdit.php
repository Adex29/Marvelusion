<?php
    require '../../../classes/users.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $userID = $_POST['UserID'];
    $user = new Users();
    $users = $user->viewIndivUser($connection, $userID);
    while($row = $users->fetch_assoc()){
?>
<div class="poster-container">
                <div class="poster">
                    <img id="img-preview-edit" src="<?php echo $row['profile_picture'] ?>" alt="">
                </div>
                <div class="upload-photo">
                  <span><input input id="file-input-edit" data-preview="img-preview-edit" type="file" name="image"></span>
                </div>
            </div>
            <div class="inputs-container">
                <div class="">
                    <label>First Name</label>
                    <input type="text" class="" name="fname" value="<?php echo $row['first_name'] ?>" required>
                </div>
                <div class="">
                    <label>Last Name</label>
                    <input type="text" class="" name="lname" value="<?php echo $row['last_name'] ?>" required>
                </div>
                <div class="">
                    <label>Email</label>
                    <input type="email" class="" name="email" value="<?php echo $row['email'] ?>" required>
                </div>
                <div class="">
                    <label>Phone</label>
                    <input type="text" class="" name="phone" value="<?php echo $row['phone'] ?>" required>
                </div>
                <div class="">
                    <label>Role</label>
                    <select name="role"  >
                        <option <?php echo ($row['access'] == "user" ? "selected= 'selected'" : "" )?> value="user">User</option>
                        <option <?php echo ($row['access'] == "admin" ? "selected= 'selected'" : "" )?>  value="admin">Admin</option>
                    </select>
                </div>
                <div class="">
                    <label>Password</label>
                    <input type="password" class="" name="password" value="<?php echo $row['password'] ?>" required>
                    <input type="hidden" name="userId" value="<?php echo $row['userId'] ?>" >
                    <input type="hidden" name="profile_picture" value="<?php echo $row['profile_picture'] ?>" >
                </div>            
            </div>
 
<?php } ?>