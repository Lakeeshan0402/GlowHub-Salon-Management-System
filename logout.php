<?php

session_start();

/* Remove all session variables */
session_unset();

/* Destroy current session */
session_destroy();

/* Redirect user to GlowHub Home Page */
header("Location: index.php");
exit();

?>
