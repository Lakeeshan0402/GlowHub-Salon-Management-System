<?php
session_start();

if(isset($_SESSION['admin_id'])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GlowHub</title>
    <link rel="stylesheet" href="../index.css?v=<?php echo time(); ?>">
</head>
<body class="auth-body">

<div class="left-panel">

```
<div class="auth-container">

    <div class="logo-box login-logo-box">
        <div class="crown">♕</div>

        <div class="logo-text">
            <h1>GlowHub</h1>
            <p>ADMIN PORTAL</p>
        </div>
    </div>

    <h2 class="auth-title">Admin Login</h2>

    <p class="auth-subtitle">
        Manage your salon business professionally.
    </p>

    <form action="admin_login_process.php" method="POST">

        <div class="form-group">
            <input type="email"
                   name="email"
                   placeholder="Admin Email"
                   required>
        </div>

        <div class="form-group">
            <input type="password"
                   name="admin_pass"
                   placeholder="Password"
                   required>
        </div>

        <button type="submit"
                class="auth-btn">
            Login
        </button>

    </form>

    <p class="auth-link">
        New here?
        <a href="register.php">Register now</a>
    </p>

</div>
```

</div>

<div class="right-panel">

```
<div class="right-content">

    <h2>Professional Salon Management</h2>

    <p>
        Manage salons, bookings and customers
        from one dashboard.
    </p>

</div>
```

</div>

</body>
</html>
