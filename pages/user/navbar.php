<!-- Navbar -->
<?php

    if(!isset($_SESSION)){
        session_start();
      }
?>
<section class="navigation">
        <div class="nav-container">
            <div class="logo center">
            <a href="../../../index.php"><img id="logo" src="../../../resources/logo/logo-full-white.png" alt="Marvelusion"></a>
            </div>
            <nav>
            <div class="nav-mobile"><a id="nav-toggle" href="#!"><span></span></a></div>
            <ul id="nav-option" class="nav-list">
                <li>
                <a href="../home/home.php">Home</a>
                </li>
                <li>
                <a href="../movie/movie.php">Movies</a>
                </li>
                <li>
                <a href="../review/review.php">Reviews</a>
                </li>
                <li>
                <a href="../contact/contact.php">Contact Us</a>
                </li>
                <li>
                <a href="../about/about.php">About Us</a>
                </li>
                <li id="user">
                <a href="#!"><img id="user-account" src="
                    <?php
                        if(isset($_SESSION['profile_picture'])){
                            if ($_SESSION['profile_picture'] !== null) {
                                echo $_SESSION['profile_picture'];
                            }else{
                                echo "../../../resources/icons/user-login-white.png";
                            }
                                echo "../" . $_SESSION['profile_picture'];
                        }else{
                            echo"../../../resources/icons/user-login-white.png";
                        }
                    ?>" alt=""><span id="log-status" class="hidden"><?php echo (isset($_SESSION['user'])) ? "Logout" : "Login"; ?></span></a>
                <ul class="hidden">
                    <?php 
                        if (isset($_SESSION['user'])) {
                            echo '
                            <li>
                            <a href="../account/account.php">Account</a>
                            </li>              
                            ';
                        }
                    ?>
                  <li><a href="<?php echo (isset($_SESSION['user'])) ? "../login/logout.php" : "../login/login.php"; ?>"><?php echo (isset($_SESSION['user'])) ? "Logout" : "Login"; ?></a></li>
                </ul>
                </li>
            </ul>
            </nav>
        </div>
    </section>