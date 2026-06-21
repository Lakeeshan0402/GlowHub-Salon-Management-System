<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>GlowHub Admin Dashboard</title>
</head>
<body>

<h1>GlowHub Admin Dashboard</h1>

<p>Welcome <?php echo $_SESSION['admin_name']; ?></p>

<a href="../logout.php">Logout</a>

</body>
</html>