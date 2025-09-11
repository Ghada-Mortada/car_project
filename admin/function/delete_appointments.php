<?php

require "connect.php";


$id = $_GET['id'];

$delete_appointments = $connect->query ("DELETE FROM appointments WHERE id = '$id'");

if($delete_appointments){
    header("location:../appointments.php");
}