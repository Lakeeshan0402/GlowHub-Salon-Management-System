<?php
include 'auth.php'; 
include 'db.php';   

// Get salons with average rating and review count
$query = "
    SELECT 
        salons.*,
        ROUND(AVG(reviews.rating), 1) AS avg_rating,
        COUNT(reviews.id) AS review_count
    FROM salons
    LEFT JOIN reviews ON salons.id = reviews.salon_id
    GROUP BY salons.id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowHub - Book Salons & Beauty Services Online</title>

    <link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">
</head>
<script>
function playHeroVideo(){
    let image = document.getElementById("heroImage");
    let video = document.getElementById("heroVideo");

    image.style.display = "none";
    video.style.display = "block";

    video.currentTime = 0;
    video.play();

    video.onended = function(){
        video.style.display = "none";
        image.style.display = "block";
    };
}
</script>
<body>

<header>
    <div class="navbar">

        <a href="index.php" class="logo">
            <div class="logo-box">
                <div class="crown">♛</div>
                <div class="logo-text">
                    <h1>GlowHub</h1>
                    <p>BEAUTY & BEYOND</p>
                </div>
            </div>
        </a>

        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                
                <?php if(is_logged_in()): ?>
                    <li><a href="#" class="login-link">👋 <?php echo get_user_name(); ?></a></li>
                <?php else: ?>
                    <li><a href="access.php" class="login-link">Login</a></li>
                <?php endif; ?>

                <li class="menu-dropdown">
                    <a href="#">Menu ☰</a>

                    <ul class="menu-box">
                        <li><a href="#explore">Explore Salon</a></li>
                        <li><a href="#services">Services</a></li>

                        <?php if(is_logged_in()): ?>
                            <?php if(!is_admin()): ?>
                                <li><a href="my_appointments.php">My Appointments</a></li>
                            <?php else: ?>
                                <li><a href="admin/dashboard.php">Admin Panel</a></li>
                            <?php endif; ?>
                            <li><a href="logout.php">Logout</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>
        </nav>

    </div>
</header>


<section class="best" id="home">

    <img id="heroImage" class="back-video" src="images/hero.jpg">

    <video id="heroVideo" class="back-video" muted>
        <source src="videos/salon-video.mp4" type="video/mp4">
    </video>

    <div class="best-content">
        <h2>UNVEIL YOUR BEST SELF</h2>

        <p>
            Luxury hair, beauty and grooming experiences tailored for you.
        </p>

        <div class="hero-buttons">
            <a href="#services" class="menu-btn">Explore Services</a>
            <a href="#" class="video-btn" onclick="playHeroVideo()">
                ▶ WATCH VIDEO
            </a>
        </div>

        <div class="hero-search">
            <h1>Find the salon near you</h1>

            <form action="search.php" method="GET">
                <input type="text" name="Location" placeholder="Enter county or city (eg: Colombo, Matara)..." required>
                <button type="submit" class="submit-btn">Search</button>
            </form>
        </div>
    </div>

</section>


<section class="services-section" id="services">
    <h2>Explore Services</h2>
    <p class="services-subtitle">Discover premium salon services for men and women.</p>

    <div class="services-grid">

        <a href="search.php?service=Hair" class="service-card">
            <div class="service-img-box">
                <img src="images/services/hair.jpg" alt="Hair Services">
            </div>
            <h3>Hair Services</h3>
            <p>Hair cuts, coloring, washing and treatments.</p>
        </a>

        <a href="search.php?service=Beauty" class="service-card">
            <div class="service-img-box">
                <img src="images/services/beauty.jpg" alt="Beauty Services">
            </div>
            <h3>Beauty Services</h3>
            <p>Facials, cleanup, skin care and bleaching.</p>
        </a>

        <a href="search.php?service=Nail" class="service-card">
            <div class="service-img-box">
                <img src="images/services/nails.jpg" alt="Nail Services">
            </div>
            <h3>Nail Services</h3>
            <p>Manicure, pedicure, nail art and gel polish.</p>
        </a>

        <a href="search.php?service=Grooming" class="service-card">
            <div class="service-img-box">
                <img src="images/services/grooming.jpg" alt="Men's Grooming">
            </div>
            <h3>Men's Grooming</h3>
            <p>Beard trim, shaving, hair styling and facials.</p>
        </a>

        <a href="search.php?service=Bridal" class="service-card">
            <div class="service-img-box">
                <img src="images/services/bridal.jpg" alt="Bridal Services">
            </div>
            <h3>Bridal Services</h3>
            <p>Bridal makeup, dressing and pre-bridal packages.</p>
        </a>

        <a href="search.php?service=Eyebrow" class="service-card">
            <div class="service-img-box">
                <img src="images/services/eyebrow.jpg" alt="Eyebrow & Lash">
            </div>
            <h3>Eyebrow & Lash</h3>
            <p>Eyebrow shaping, threading, tinting and lashes.</p>
        </a>

        <a href="search.php?service=Spa" class="service-card">
            <div class="service-img-box">
                <img src="images/services/spa.jpg" alt="Spa & Massage">
            </div>
            <h3>Spa & Massage</h3>
            <p>Head massage, hair spa, body spa and relaxation.</p>
        </a>

        <a href="search.php?service=Skin" class="service-card">
            <div class="service-img-box">
                <img src="images/services/skin.jpg" alt="Skin & Body Care">
            </div>
            <h3>Skin & Body Care</h3>
            <p>Waxing, body scrubs, tanning and custom treatments.</p>
        </a>

    </div>
</section>


<section class="salon-section" id="explore">

    <h2>Recommended Salons</h2>

    <div class="salon-grid">

        <?php while($salon = mysqli_fetch_assoc($result)): ?>

            <a href="salon_details.php?id=<?php echo $salon['id']; ?>" class="salon-card">

                <div class="salon-img-box">
                    <img src="admin/uploads/<?php echo $salon['salon_image']; ?>" alt="Salon Image">
                    <span class="featured-badge">Featured</span>
                    <span class="heart">♡</span>
                </div>

                <div class="salon-info">

                    <div class="salon-title-row">
                        <h3><?php echo $salon['salon_name']; ?></h3>

                        <span class="rating">
                            ⭐ <?php echo $salon['avg_rating'] ? $salon['avg_rating'] : 'New'; ?>
                        </span>
                    </div>

                    <p class="location">
                        <?php echo $salon['location']; ?>
                    </p>

                    <p class="details">
                        <?php echo $salon['review_count']; ?> reviews
                    </p>

                    <p class="details">
                        Beauty Salon • Available for bookings
                    </p>

                </div>

            </a>

        <?php endwhile; ?>

    </div>

</section>

</body>
</html>