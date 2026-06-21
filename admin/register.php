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
    <title>Admin Register - GlowHub</title>
    <link rel="stylesheet" href="../index.css?v=<?php echo time(); ?>">
</head>
<body class="auth-body">

<div class="left-panel">

```
<div class="auth-container auth-container-wide">

    <div class="logo-box login-logo-box">

        <div class="crown">♕</div>

        <div class="logo-text">
            <h1>GlowHub</h1>
            <p>ADMIN PORTAL</p>
        </div>

    </div>

    <h2 class="auth-title">Create Admin Account</h2>

    <p class="auth-subtitle">
        Start managing salons, bookings and customers professionally.
    </p>

    <form action="admin_register_process.php" method="POST" autocomplete="off">

        <div class="auth-grid">

            <div class="form-group">
                <input type="text"
                       name="fullname"
                       placeholder="Full Name"
                       required>
            </div>

            <div class="form-group">
                <input type="email"
                       name="email"
                       placeholder="Email Address"
                       required>
            </div>

            <div class="form-group">
                <input type="text"
                       name="phone"
                       placeholder="Phone Number"
                       required>
            </div>

            <div class="form-group">
                <input type="password"
                       name="admin_pass"
                       placeholder="New Password"
                       required>
            </div>

            <div class="form-group">
                <input type="password"
                       name="confirm_pass"
                       placeholder="Confirm Password"
                       required>
            </div>

        </div>

        <button type="submit" class="auth-btn">
            Create Admin
        </button>

    </form>

    <p class="auth-link">
        Already an admin?
        <a href="login.php">Login here</a>
    </p>

</div>
```

</div>

<div class="right-panel">

```
<div class="right-content">

    <h2>Professional Salon Management</h2>

    <p>
        Create and manage salons,
        appointments and customers
        from one powerful dashboard.
    </p>

</div>
```

</div>

</body>
</html>
