<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        echo "<script>
                alert('Please fill all fields!');
                window.location='login.php';
              </script>";
        exit();
    }

    $email = mysqli_real_escape_string($conn, $email);

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            echo "<script>
                    alert('Login Successful!');
                    window.location='index.php';
                  </script>";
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
                alert('No account found with this email!');
                window.location='login.php';
              </script>";
        exit();
    }
}
?>