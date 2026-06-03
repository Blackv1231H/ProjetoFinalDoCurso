<?php
session_start();

session_unset();
session_destroy();

header("Location: ../pages/loginVoluntario.php");
exit();
?>