<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../navbar.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        include '../navbar.php';
        require '../../../classes/tickets.php';
        require '../../../database/ConnectDB.php';

        $connection = connect();
        $ticket = new Tickets();
        $userId = $_SESSION['userId'];
        $tickets = $ticket->getUserTicketById($connection, $userId);
    ?>

    <div class="container">
        <div class="header">
            <div class="image" style="background-image: url(<?php echo $_SESSION['profile_picture'] ?>);"></div>
            <div class="content">
                <?php                        
                    echo"
                        <h3>{$_SESSION['user_name']}</h3>
                        <h5>{$_SESSION['user']}</h5>
                    ";
                ?>
                <input type="button" class="edit" value="Edit Profile">
            </div>
        </div>
        <div class="body">
            <h1>Tickets</h1>
            <div class="tickets">
                <!-- Ticket -->

                <?php
                    $tickets = $ticket->getUserTicketById($connection, $userId);
                    $num_result = $tickets->num_rows;
                    if ($num_result > 0) {
                        for($i=0; $i<$num_result; $i++) {
                            $row = $tickets->fetch_assoc();
                           if($row['archive'] == 1){
                                echo "
                                <div class='ticket' style='background-image: url({$row['poster']});'>
                                    <div class='details'>
                                        <h2>{$row['title']}</h2>
                                        <div class='row'>
                                            <div class='date'>{$row['date']}</div>
                                            <div class='schedule'>{$row['schedule']}</div>
                                            <div class='cinema'>{$row['cinemaName']}</div>
                                        </div>
                                        <div class='row2'>
                                            <div class='group'>
                                                <span class='attribute'>{$row['quantity']} - Seat(s)</span>
                                                <span class='data'></span>
                                            </div>
                                            <div class='food'>
                                                <span class='attribute'>Foods</span>
                                                <div class='foods-list'>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='price'></div>
                                    <div class='barcode'>
                                        <div class='barcode-content'>0404202315000CIN15$i</div>
                                    </div>
                                </div>
                                ";
                            }
                        }
                    } else {
                        echo "No tickets found.";
                    }
                    ?>

                
                
            </div>
        </div>
    </div>
</body>
<script src="../navbar.js"></script>
<script src="script.js"></script>
</html>