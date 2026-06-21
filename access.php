<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Access - GlowHub Luxury</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    height: 100vh;
    overflow: hidden;
    background: #050505;
}

.access-page {
    width: 100%;
    height: 100vh;
    display: flex;
}

/* LEFT SIDE - CONTENT AREA */
.left {
    width: 50%;
    background: #0d0d0d;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    border-right: 1px solid rgba(212, 175, 55, 0.2);
}

.left-content {
    width: 75%;
}

.bg-icon {
    position: absolute;
    top: 10%;
    left: 10%;
    font-size: 150px;
    color: rgba(212, 175, 55, 0.03);
    user-select: none;
}

.title {
    font-size: 42px;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 40px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.title span {
    color: #d4af37; /* Premium Gold */
}

.option-card {
    width: 100%;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(212, 175, 55, 0.2);
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
}

.option-card:hover {
    background: rgba(212, 175, 55, 0.05);
    border-color: #d4af37;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
}

.card-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.icon-circle {
    width: 55px;
    height: 55px;
    background: rgba(212, 175, 55, 0.1);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #d4af37;
    font-size: 24px;
    border: 1px solid rgba(212, 175, 55, 0.3);
}

.option-text h2 {
    color: #ffffff;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 4px;
}

.option-text p {
    color: #8f8f8f;
    font-size: 13px;
}

.arrow {
    color: #d4af37;
    font-size: 24px;
    transition: transform 0.3s;
}

.option-card:hover .arrow {
    transform: translateX(5px);
}

/* RIGHT SIDE - IMAGE AREA */
.right {
    width: 50%;
    position: relative;
}

.right img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* පින්තූරය ඉරෙන්නේ නැතුව frame එකට fit වෙයි */
    display: block;
    filter: none; /* පින්තූරයේ පාට වෙනස් කරන කිසිම effect එකක් නැති කරයි */
    -webkit-filter: none;
}

.right::after {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
}

.brand {
    position: absolute;
    bottom: 40px;
    right: 40px;
    text-align: right;
    z-index: 2;
}

.brand h2 {
    color: #d4af37;
    font-size: 36px;
    letter-spacing: 3px;
    text-transform: uppercase;
    font-weight: 800;
    margin: 0;
}

.brand p {
    color: #ffffff;
    font-size: 12px;
    letter-spacing: 4px;
    text-transform: uppercase;
    opacity: 0.8;
}

@media (max-width: 900px) {
    .right { display: none; }
    .left { width: 100%; }
}
</style>
</head>

<body>

<div class="access-page">

    <div class="left">
        <div class="bg-icon">♛</div>

        <div class="left-content">
            <h1 class="title">
                Sign up / <span>Sign in</span>
            </h1>

            <a href="login.php" class="option-card">
                <div class="card-left">
                    <div class="icon-circle">♙</div>
                    <div class="option-text">
                        <h2>Customer Account</h2>
                        <p>Book salons and premium beauty services</p>
                    </div>
                </div>
                <div class="arrow">→</div>
            </a>

            <a href="admin/login.php" class="option-card">
                <div class="card-left">
                    <div class="icon-circle">▣</div>
                    <div class="option-text">
                        <h2>Salon Professional</h2>
                        <p>Manage and grow your luxury salon business</p>
                    </div>
                </div>
                <div class="arrow">→</div>
            </a>
        </div>
    </div>

    <div class="right">
        <img src="images/hero2.jpg" alt="GlowHub Luxury">
        
        <div class="brand">
            <h2>GlowHub</h2>
            <p>Beauty & Beyond</p>
        </div>
    </div>

</div> 
</body>
</html>