<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Contact Forms</h2>
        </div>
        <div class="">
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>

<?php
  $connection = connect();
  $contact = new Contacts();
  $contacts = $contact->viewContact($connection);
  $num_result = $contacts->num_rows;

  for($i=0; $i<$num_result; $i++) {
    $row = $contacts->fetch_assoc();
    if($row['archive'] == 1){
      echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['message']}</td>
            ";

            echo "
                  <td>
                  <span class='action'>
                  <button data-review-id =" . $row['messageId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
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