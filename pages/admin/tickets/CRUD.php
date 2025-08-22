<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Tickets</h2>
        </div>
        <div class="">
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>Ticket ID</th>
          <th>Name</th>
          <th>Movie</th>
          <th>Quantity</th>
          <th>Date</th>
          <th>Schedule</th>
          <th>Total</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <!-- row -->
        <?php

            $connection = connect();
            $ticket = new Tickets();
            $tickets = $ticket->viewTicket($connection);
            $num_result = $tickets->num_rows;

            for($i=0; $i<$num_result; $i++) {
              $row = $tickets->fetch_assoc();
              if($row['archive'] == 1){
                echo "
                  <td>{$row['ticketId']}</td>
                  <td>J{$row['user_name']}</td>
                  <td>{$row['title']}</td>
                  <td>{$row['quantity']}</td>
                  <td>{$row['date']}</td>
                  <td>{$row['schedule']}</td>
                  <td>{$row['total']}</td>
                  <!-- <td>
                    <input id='cinema$i' type='checkbox'>
                    <label for='cinema$i' class='check-trail'>
                      <span class='check-handler'></span>
                    </label>
                  </td> -->
                  <td>
                    <span class='action'>
                      <button class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
                    </span>
                  </td>
                </tr>
              ";
              }
            }
            ?>
        <tr>
        
      </tbody>
    </table>
  </div>
</div>