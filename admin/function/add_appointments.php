<?php 

if($_SERVER['REQUEST_METHOD'] == "POST"){
    require "connect.php";


$name = $_POST['N_name'];
$email = $_POST['N_email'];
$date = $_POST['N_date'];
$time = $_POST['N_time'];
$notes = $_POST['N_notes'];


$date = date("Y-m-d", strtotime($date));



$insert_appointments = $connect -> query("INSERT INTO appointments 
(name, email,appointment_date, appointment_time,notes,status) 
VALUES 
('$name','$email','$date','$time','$notes',0)");

if($insert_appointments){
   echo "<div class='alert alert-success'>appointment add successfully</div>";

}


}


