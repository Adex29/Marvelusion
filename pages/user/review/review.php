<?php
    
    if(!isset($_SESSION)){
        session_start();
    }

    include'../../../../Marvelusion/classes/reviews.php';
    include'../../../../Marvelusion/database/ConnectDB.php';
    $connection = connect();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews</title>
    <link rel="stylesheet" href="../../variables.css">
    <link rel="stylesheet" href="../navbar.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="spacer"></div>
    <h1>REVIEWS</h1>
    <div class="reviews">
        <div class="review-header">
            <div class="text">
                <h1>Did you enjoy using our service?</h1>
                <p>We'd love to hear your thoughts!
                    Your feedback is important to us,
                    as it helps us improve our offerings and 
                    provide better experiences for our customers.</p>
            </div>
            <input type="button" class="btn-review" value="Write a Review">
        </div>
        <?php

            $review = new Reviews();
            $reviews = $review->viewReviewUser($connection);
            $num_result = $reviews->num_rows;

            for($i=0; $i<$num_result; $i++) {
                $row = $reviews->fetch_assoc();
                if($row['archive'] == 1){
                    if($row['isActive'] == 1){
                        echo "<div class='review-box'>";
                        echo "<div class='qoutes'>";
                        echo "<img src='../../../resources/icons/quote.png' alt=''>";
                        echo "</div>";
                        echo "<div class='box-header'>";
                        echo '<div class="user-dp" style="background-image:url(' . $row['profile_picture'] .'"></div>'; 
                        echo "<div class='user'>";
                        echo "<h4>{$row['name']}</h4>";
                        echo "<span class='stars'>";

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
                        
                        echo "</span>";
                        echo "</div>";
                        echo "</div>";
                        echo "<p class='review-body'>";
                        echo "{$row['subject']}";
                        echo "</p>";
                        echo "</div>";

                    }
                }
                
            }   
        ?>
    </div>
    
    <div class="add-review-container">
        <div class="header">
            <button type="button" class="close">&times;</button>
        </div>
        <div class="stars">
            <?php
                $current_url = 'http' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                if(isset($_SESSION['user'])){
                    echo '
                    <form action="" method="post" enctype="multipart/form-data">
                        <input class="star star-5" id="star-5-2" type="radio" name="review-star" value="5" required>
                        <label class="star star-5" for="star-5-2"></label>
                        <input class="star star-4" id="star-4-2" type="radio" name="review-star" value="4" required>
                        <label class="star star-4" for="star-4-2"></label>
                        <input class="star star-3" id="star-3-2" type="radio" name="review-star" value="3" required>
                        <label class="star star-3" for="star-3-2"></label>
                        <input class="star star-2" id="star-2-2" type="radio" name="review-star" value="2" required>
                        <label class="star star-2" for="star-2-2"></label>
                        <input class="star star-1" id="star-1-2" type="radio" name="review-star" value="1" required>
                        <label class="star star-1" for="star-1-2"></label>
                        <div class="rev-box">
                            <textarea class="review" col="30" name="review" required placeholder="Write your review..."></textarea>
                        </div>
                        <input class="submit-review btn-review redbt" name="submit" type="submit" value="Submit">
                    </form>
                    ';

                    $userId = $_SESSION['userId'];
                    $subject = "";
                    $rating = "";

                    if(isset($_POST['review'])){
                        $review = $_POST['review'];
                    }
                    if(isset($_POST['review-star'])){
                        $rating = $_POST['review-star'];
                    }

                    if(isset($_POST['submit'])){
                        $review = new Reviews($userId, $review, $rating);
                        $review->addReview($connection);
                        echo "<meta http-equiv='refresh' content='0;url=review.php'>";
                    }
                }else{
                    echo '
                    <div>
                        <h4>Log in to post a review.</h4>
                        <a href="../login/login.php?url='. $current_url . '"><input type="button" class="btn-login" value="Login"></a>
                    </div>
                    ';
                }
            ?>
        </div>
    </div>

    

   

      


<!-- Page Mask -->
<div id="page-mask" class="transition"></div>


</body>
<script src="script.js"></script>
<script src="../navbar.js"></script>
</html>