<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Users</h2>
        </div>
        <div class="">
          <button class="add"><span class="btn-green">Add New User</span></button>
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Role</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <!-- row -->

        <?php

            $connection = connect();
            $user = new Users();
            $user = $user->viewUser($connection);

            // loop through movies and generate table rows
            while ($row = $user->fetch_assoc()) {
              if($row['archive'] == 1){
                echo "<tr>
                      <td>{$row['first_name']}</td>
                      <td>{$row['last_name']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['phone']}</td>
                      <td>{$row['access']}</td>
                      <td>
                        <span class='action'>
                        <button data-movie-id =" . $row['userId'] . " class='edit'><img src='../../../resources/icons/edit.png' alt='' width='25px'></button>
                        <button data-movie-id =" . $row['userId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
                        </span>
                      </td>
                    </tr>
                ";
              }
            }
        ?>
        
      </tbody>
    </table>
  </div>
</div>