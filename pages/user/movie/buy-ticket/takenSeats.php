<?php
    require '../../../../classes/tickets.php';
    require '../../../../database/ConnectDB.php';
    $connection = connect();
    
    $cinemaId = $_POST['cinemaid'];
    $date = $_POST['date'];
    if(empty($date)){
        echo '<h1>Select Date!</h1>';
    } else {
        $schedule = $_POST['schedule'];

        /* echo "Cinema ID = $cinemaId";
        echo "date = $date";
        echo "schedule = $schedule"; */

        /* $cinemaId = 2;
        $date = '2023-05-05';
        $schedule = '1:00'; */

        $seatsTaken = array(); 


        $ticket = new Tickets();
        $takenSeats = $ticket->viewTakenSeats($connection, $cinemaId, $date, $schedule);
        while ($row = $takenSeats->fetch_assoc()) {
            array_push($seatsTaken, $row['seat']); 
        }


        $columns = 9;
        $rows = 9;
        $letter = 'A';
        

        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $columns; $j++) {
                $seatID = $letter . $j;
                if (in_array($seatID, $seatsTaken)) {
                    echo "<div data-seat-id=".$letter.$j." class='seat taken'>". $seatID ."</div>";
                } else {
                    echo "<div data-seat-id=".$letter.$j." class='seat'>". $seatID ."</div>";
                }
            }
            $letter++;
        }
    }
?>
