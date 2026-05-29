<?php
session_start();
session_unset();
session_destroy();
header("Location: /proyectoFinalGrado/calderonDrive/app/views/inicio.php");
exit();
?>
