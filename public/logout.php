<?php

    // sistema de log out
    session_start();
    session_destroy();
     
    header("Location: ../index.php");
    exit();

?>