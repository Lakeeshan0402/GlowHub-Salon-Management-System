<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - GlowHub Luxury</title>

<link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">

</head>

<body class="auth-body">

<div class="left-panel">

<div class="auth-container auth-container-wide">

<div class="logo-box login-logo-box">

<div class="crown">♕</div>

<div class="logo-text">
<h1>GlowHub</h1>
<p>BEAUTY & BEYOND</p>
</div>

</div>

<h2 class="auth-title">GlowHub</h2>

<p class="brand-text">
BEAUTY & BEYOND
</p>

<p class="auth-subtitle">
Create your GlowHub account and start booking luxury salon services.
</p>

<form action="register_process.php" method="POST" autocomplete="off">

<div class="auth-grid">

<div class="form-group">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

</div>

<div class="form-group">

<input
type="email"
name="email"
placeholder="Email Address"
required>

</div>

<div class="form-group">

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

</div>

<div class="form-group">

<input
type="password"
name="password"
placeholder="Password"
required>

</div>

</div>

<button
type="submit"
class="auth-btn">

Register

</button>

</form>

<p class="auth-link">

Already a user?

<a href="login.php">

Login here

</a>

</p>

</div>

</div>

<div class="right-panel">

<div class="right-content">

<h2>
Beauty & Beyond
</h2>

<p>
Discover premium salons,
luxury treatments and
book appointments easily.
</p>

</div>

</div>

</body>
</html>