<?php 
require "../connect.php";

$id = $_GET['id'];

$delete_services =$connect->query("DELETE FROM services WHERE id = '$id'");

if($delete_service){
    header("location:../../services.php");
}