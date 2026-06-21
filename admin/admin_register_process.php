<?php

session_start();
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $admin_pass = $_POST['admin_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    // Check password confirmation
    if ($admin_pass != $confirm_pass) {

        echo "<script>
                alert('Passwords do not match!');
                window.location='register.php';
              </script>";
        exit();
    }

    // Check existing email
    $check_email = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($result) > 0) {

        echo "<script>
                alert('This email is already registered!');
                window.location='register.php';
              </script>";
        exit();
    }

    // Hash password
    $password = password_hash($admin_pass, PASSWORD_DEFAULT);

    // Admin role
    $role = 'admin';

    // Insert admin
    $insert_admin = "INSERT INTO users
    (full_name, phone, email, password, role)
    VALUES
    ('$fullname', '$phone', '$email', '$password', '$role')";

    if (mysqli_query($conn, $insert_admin)) {

        echo "<script>
                alert('GlowHub Admin Account Created Successfully!');
                window.location='login.php';
              </script>";
        exit();

    } else {

        die('Database Error: ' . mysqli_error($conn));
    }
}
?>
