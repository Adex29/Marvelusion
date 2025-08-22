<?php
    require '../../../classes/users.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $userID = $_POST['movieID'];
    $user = new Users();
    $users = $user->viewIndivUser($connection, $userID);
    while($row = $users->fetch_assoc()){
?>
<div class="poster-container">
                <div class="poster">
                    <img src="../../../resources/icons/black-icon/user-login.png" alt="">
                </div>
                <div class="upload-photo">
                  <span><input type="file" name="image" required></span>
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
 
<?php } ?>