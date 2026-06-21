<?php
session_start();
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['admin_pass'];

    // Check admin account
    $sql = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];

            header("Location: dashboard.php");
            exit();

        } else {

            echo "<script>
                    alert('Invalid Password!');
                    window.location='login.php';
                  </script>";
            exit();
        }

    } else {

        echo "<script>
                alert('Access Denied! Admin account not found.');
                window.location='login.php';
              </script>";
        exit();
    }
}
?>
