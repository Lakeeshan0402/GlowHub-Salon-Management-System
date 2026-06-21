<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check if email already exists
    $check_email_query = "SELECT * FROM users WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_result) > 0) {

        echo "<script>
                alert('This email is already registered!');
                window.location='register.php';
              </script>";
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Default role
    $role = 'customer';

    // Insert data
    $insert_query = "INSERT INTO users
    (full_name, phone, email, password, role)
    VALUES
    ('$fullname', '$phone', '$email', '$hashed_password', '$role')";

    if (mysqli_query($conn, $insert_query)) {

        echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
              </script>";
        exit();

    } else {

        die("Database Error : " . mysqli_error($conn));
    }
}
?>
