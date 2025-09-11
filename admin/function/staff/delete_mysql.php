<?php 
require "../connect.php";

$id = $_GET['id'];

$delete_staff =$connect->query("DELETE FROM staff WHERE id = '$id'");

if($delete_staff){
    header("location:../../staff.php");
}