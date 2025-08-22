<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- slidercss -->
    <!-- <link rel="stylesheet" href="test/add.css">
    <link rel="stylesheet" href="test/style.css"> -->

    <!-- css -->
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="test/movies2/style.css">
</head>
<body>
    <!-- Navbar -->
    <section class="navigation">
        <div class="nav-container">
            <div class="logo center">
            <a href="#!"><img id="logo" src="logo/logo-full-white.png" alt="Marvelusion"></a>
            </div>
            <nav>
            <div class="nav-mobile"><a id="nav-toggle" href="#!"><span></span></a></div>
            <ul class="nav-list">
                <li>
                <a href="#!">Home</a>
                </li>
                <li>
                <a href="#!">Movies</a>
                </li>
                <li>
                <a href="#!">Reviews</a>
                </li>
                <li>
                <a href="#!">Contact US</a>
                </li>
                <li>
                <a href="#!">About Us</a>
                </li>
                <li>
                <a href="#!"><img src="logo/user-white.png" alt=""></a>
                </li>
            </ul>
            </nav>
        </div>
    </section>

    <!-- Slider -->
  <p class="spacer"></p>
  <div class="swiper-container">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <div class="slide-inner" style="background-image:url(images/1.jpg)"></div>
      </div>
      <div class="swiper-slide">
        <div class="slide-inner" style="background-image:url(images/2.jpg)"></div>
      </div>
      <div class="swiper-slide">
        <div class="slide-inner" style="background-image:url(images/3.jpg)"></div>
      </div>
      <div class="swiper-slide">
        <div class="slide-inner" style="background-image:url(images/4.jpg)"></div>
      </div>
    </div>
    <div class="swiper-button-next swiper-button-white"></div>
    <div class="swiper-button-prev swiper-button-white"></div>
  </div>

    <!-- NOW SHOWING -->
    <main class="page-content">
    <div class="card">
        <div class="content">
            <h2 class="title">Mountain View</h2>
            <p class="copy">Check out all of these gorgeous mountain trips with beautiful views of, you guessed it, the mountains</p><button class="btn">View Trips</button>
        </div>
    </div>
    <div class="card">
        <div class="content">
            <h2 class="title">To The Beach</h2>
            <p class="copy">Plan your next beach trip with these fabulous destinations</p><button class="btn">View Trips</button>
        </div>
    </div>
    <div class="card">
        <div class="content">
            <h2 class="title">Desert Destinations</h2>
            <p class="copy">It's the desert you've always dreamed of</p><button class="btn">Book Now</button>
        </div>
    </div>
    <div class="card">
        <div class="content">
            <h2 class="title">Explore The Galaxy</h2>
            <p class="copy">Seriously, straight up, just blast off into outer space today</p><button class="btn">Book Now</button>
        </div>
    </div>
    <div class="card" style="background-image: url(https://images.unsplash.com/photo-1517021897933-0e0319cfbc28?ixlib=rb-1.2.1&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=400&fit=max&ixid=eyJhcHBfaWQiOjE0NTg5fQ);">
        <div class="content">
            <h2 class="title">Explore The Galaxy</h2>
            <p class="copy">Seriously, straight up, just blast off into outer space today</p><button class="btn">Book Now</button>
        </div>
    </div>
</main>

<!-- <article>
  <h2>Navigation</h2>
  <p>Responsive Dropdown Navigation Bar.</p>
  <p>Want to see how it's made? <a href="http://www.taniarascia.com/responsive-dropdown-navigation-bar/">Read the tutorial!</a></p>
</article> -->
</body>
<script src="nav.js"></script>
<!-- swiper js -->
<script src="test/add.js"></script>
<script src="test/script.js"></script>
</html>