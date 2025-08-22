<?php
    require_once('../../../classes/movies.php');
    require_once('../../../database/ConnectDB.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../navbar.css">
    <link rel="stylesheet" href="movie-details.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="buy-ticket/ticket.css">
    <link rel="stylesheet" href="buy-ticket/input-number.css">
</head>
<body>
    <?php
    
    include '../navbar.php';

        $movieId = "";
        $connection = connect();

        if(isset($_GET['movieid'])){
           $movieId = $_GET['movieid'];
        }

        $movie = new Movies();
        $movies = $movie->viewIndivMovie($connection, $movieId);
        $row = $movies->fetch_assoc();



        echo "<div class='movie-details-container flex-center'>";
        echo "<div class='movie-details' style='background-image: url({$row['poster']});'>";
        echo "        <div class='poster flex-center'>";
        echo "            <img src='{$row['poster']}' alt=''>";
        echo "        </div>";
        echo "        <div class='text-movie-cont'>";
        echo "            <div class='mr-grid'>";
        echo "                <div class='col1'>";
        echo "                    <h1>{$row['title']}</h1>";
        echo "                    <ul class='movie-gen'>";
        echo "                        <li>P{$row['rating']} /</li>";
        echo "                        <li>{$row['duration']}  /</li>";
        echo "                        <li>{$row['genre']}</li>";
        echo "                    </ul>";
        echo "                </div>";
        echo "            </div>";
        echo "            <div class='mr-grid summary-row'>";
        echo "                <div class='col2'>";
        echo "                    <h5>SUMMARY</h5>";
        echo "                </div>";
        echo "            </div>";
        echo "            <div class='mr-grid'>";
        echo "                <div class='col1'>";
        echo "                    <p class='movie-description'>{$row['synopsis']}.</p>";
        echo "                </div>";
        echo "            </div>";
        echo "            <div class='mr-grid actors-row'>";
        echo "                <div class='col1'>";
        echo "                    <p class='movie-actors'>{$row['cast']}</p>";
        echo "                </div>";
        echo "            </div>";
        echo "            <div class='mr-grid'>";
        echo "                <div class='schedule col1'>";
        echo "                    <h5>SCHEDULE</h5>";
        echo "                    <ul>";
        echo "                        <li>1:00 PM</li>";
        echo "                        <li>3:40 PM</li>";
        echo "                        <li>6:20 PM</li>";
        echo "                        <li>9:00 PM</li>";
        echo "                    </ul>";
        echo "                </div>";
        echo "            </div>";
        echo "            <div class='mr-grid action-row'>";
        echo "                <div class='col2'>";
        echo "                    <a href='#!' id='buy-ticket'><div class='buy-btn'><h3>BUY TICKETS</h3></div></a>";
        echo "                </div>";
        echo "                <div class='col2'>";
        echo "                    <button id='watch-trailer' class='btn-unset'>";
        echo "                        <div class='trailer-btn'>";
        echo "                            <img src='../../../resources/icons/play-button-white.png' alt=''>";
        echo "                            <h3>WATCH TRAILER</h3>";
        echo "                        </div>";
        echo "                    </button>";
        echo "                </div>";
        echo "            </div>";
        echo "        </div>";
        echo "    </div>";
        echo "</div>";
    ?>



    <?php include 'now-showing.php'?>

    <!-- Trailer -->

    <div class="modal-container">
        <div id="trailer-container" class="modal">
            <iframe id="trailer" src="<?php echo "{$row['trailer']}" ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>
    </div>

    <!-- Ticket -->
    <?php
        include 'buy-ticket/ticket-modal.php'
    ?>
    <!-- Page Mask -->
    <div id="page-mask" class="transition"></div>
</body>
<script src="../navbar.js"></script>
<script src="movie-details.js"></script>
<script src="buy-ticket/ticket.js"></script>
</html>