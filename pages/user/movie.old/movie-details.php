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
    <?php include '../navbar.php'?>
    <div class="movie-details-container flex-center">
        <div class="movie-details" style="background-image: url(../../../resources/images/movie_banner/1.jpg);">
            <div class="poster flex-center">
                <img src="../../../resources/images/movie_poster/1.jpeg" alt="">
            </div>
            <div class="text-movie-cont">
                <div class="mr-grid">
                    <div class="col1">
                        <h1>Avengers: Age of Ultron</h1>
                        <ul class="movie-gen">
                        <li>PG-13  /</li>
                        <li>2h 49min  /</li>
                        <li>Superhero, Action, Sci-Fi,</li>
                        </ul>
                    </div>
                </div>
                <div class="mr-grid summary-row">
                <div class="col2">
                    <h5>SUMMARY</h5>
                </div>
                <!-- <div class="col2">
                    <ul class="movie-likes">
                    <li><i class="material-icons">&#xE813;</i>124</li>
                    <li><i class="material-icons">&#xE813;</i>3</li>
                    </ul>
                </div> -->
                </div>
                <div class="mr-grid">
                    <div class="col1">
                        <p class="movie-description">When Tony Stark (Robert Downey Jr.) jump-starts a dormant peacekeeping 
                            program, things go terribly awry, forcing him, Thor (Chris Hemsworth), the Incredible 
                            Hulk (Mark Ruffalo) and the rest of the Avengers to reassemble. As the fate of Earth hangs 
                            in the balance, the team is put to the ultimate test as they battle Ultron, a technological 
                            terror hell-bent on human extinction. Along the way, they encounter two mysterious and powerful 
                            newcomers, Pietro and Wanda Maximoff.</p>
                    </div>
                </div>
                <div class="mr-grid actors-row">
                    <div class="col1">
                        <p class="movie-actors">Robert Downey Jr., Chris Evans, Mark Ruffalo, Scarlett Johansson</p>
                    </div>
                </div>
                 <!-- Schedule -->
                <div class="mr-grid">
                    <div class="schedule col1">
                        <h5>SCHEDULE</h5>
                        <ul>
                            <li>1:00 PM</li>
                            <li>3:40 PM</li>
                            <li>6:20 PM</li>
                            <li>9:00 PM</li>
                        </ul>
                    </div>
                </div>
                <div class="mr-grid action-row">
                    <div class="col2">
                        <a href="#!" id="buy-ticket"><div class="buy-btn"><h3>BUY TICKETS</h3></div></a>
                    </div>
                    <div class="col2">
                        <button id="watch-trailer" class="btn-unset">
                            <div class="trailer-btn">
                                <img src="../../../resources/icons/play-button-white.png" alt="">
                                <h3>WATCH TRAILER</h3>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'now-showing.php'?>

    <!-- Trailer -->

    <div class="modal-container">
        <div id="trailer-container" class="modal">
            <iframe id="trailer" src="https://www.youtube.com/embed/tmeOjFno6Do" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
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