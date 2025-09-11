<?php 
session_start();
session_unset();
session_destroy();


header("location:../../auth-normal-sign-in.php");