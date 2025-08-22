<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Promo Slider</h2>
        </div>
        <div class="">
          <button class="add"><span class="btn-green">Add New Food</span></button>
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Availability</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <!-- row -->
         <?php

            $connection = connect();
            $food = new Foods();
            $foods = $food->viewFood($connection);
            $num_result = $foods->num_rows;

            for($i=0; $i<$num_result; $i++) {
              $row = $foods->fetch_assoc();
              if($row['archive'] == 1){
                $active = ($row['isActive']) ? 'checked' : '';
                echo "<tr>
                       <td><img class='food'src='{$row['image']}' alt=''></td>
                      <td>{$row['name']}</td>
                      <td>{$row['price']}</td>
                      <td>{$row['stock']}</td>
                      <td>
                      <input id='cinema$i' data-id='" . $row['foodId'] . "' class='check-box' type='checkbox'" . $active . ">
                        <label for='cinema$i' class='check-trail'>
                          <span class='check-handler'></span>
                        </label>
                      </td>
                      <td>
                        <span class='action'>
                          <button data-food-id =" . $row['foodId'] . " class='edit'><img src='../../../resources/icons/edit.png' alt='' width='25px'></button>
                          <button data-food-id =" . $row['foodId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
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