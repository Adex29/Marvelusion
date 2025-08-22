<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Reviews</h2>
        </div>
        <div class="">
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>User Name</th>
          <th>Review</th>
          <th>Rating</th>
          <th>Approval</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>

<?php
  $connection = connect();
  $review = new Reviews();
  $reviews = $review->viewReviewUser($connection);
  $num_result = $reviews->num_rows;

  for($i=0; $i<$num_result; $i++) {
    $row = $reviews->fetch_assoc();
    if($row['archive'] == 1){
      echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['subject']}</td>
            <td>
            <span class='stars'>
            ";

      $star = $row['rating'];
      if ($star == 1) {
          for($j = 0; $j < 5; $j++){
              if ($j < $star) {
                  echo '<span class="star solid red"></span>';
              } else {
                  echo '<span class="star hollow red"></span>';
              }
          }
      } else {
          for($j = 0; $j < 5; $j++){
              if ($j < $star) {
                  echo '<span class="star solid"></span>';
              } else {
                  echo '<span class="star hollow"></span>';
              }
          }
      }
            $active = ($row['isActive']) ? 'checked' : '';
            echo "</span>
                  </td>
                  <td>
                  <input id='review" . $i+1 . "' data-id='" . $row['reviewId'] . "' class='check-box' type='checkbox'" . $active . ">
                  <label for='review" . $i+1 . "' class='check-trail'>
                  <span class='check-handler'></span>
                  </label>
                  </td>
                  <td>
                  <span class='action'>
                  <button data-review-id =" . $row['reviewId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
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