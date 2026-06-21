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
<title>Login - GlowHub Luxury</title>

<link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">

<script>
function togglePassword(){

    let pass = document.getElementById("password");

    if(pass.type === "password"){
        pass.type = "text";
    }else{
        pass.type = "password";
    }

}
</script>

</head>

<body class="auth-body">

<div class="left-panel">

<div class="auth-container">

<div class="logo-box login-logo-box">

<div class="crown">♕</div>

<div class="logo-text">
<h1>GlowHub</h1>
<p>BEAUTY & BEYOND</p>
</div>

</div>

<h2 class="auth-title">GlowHub</h2>

<p class="logo-tagline">
BEAUTY & BEYOND
</p>

<p class="auth-subtitle">
Create an account or log in to book and manage your appointments
</p>

<form action="login_process.php" method="POST" autocomplete="off">

<div class="form-group">

<input
type="email"
name="email"
placeholder="Email Address"
required>

</div>

<div class="password-box">

<input
type="password"
id="password"
name="password"
placeholder="Password"
required>

<span
class="eye-icon"
onclick="togglePassword()">

👁

</span>

</div>

<div class="forgot-box">

<a href="forgot-password.php">

Forgot Password?

</a>

</div>

<button
type="submit"
class="auth-btn">

Continue

</button>

</form>

<p class="login-note">
Secure login powered by GlowHub
</p>

<p class="auth-link">

Don't have an account?

<a href="register.php">

Create Account

</a>

</p>

<p class="auth-link">

Have a business account?

<a href="admin/login.php">

Go to GlowHub for professionals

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