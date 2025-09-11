<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require "../connect.php";

    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $description = $_POST['description'];
    $status = $_POST['status'];
        
    $img = $_FILES['img']['name'];
    $img_count = count($img);
    $img_group = array();

    for($i=0;$i<$img_count;$i++){
    if($_FILES['img']['error'][$i] == 0){
        $extentions = array("jpg","jpeg","png","gif","jfif");
        $img_ext = pathinfo($img[$i],PATHINFO_EXTENSION);

        if(in_array($img_ext,$extentions)){

            if($_FILES['img']['size'][$i] <= 1000000){

                $file_name = md5(uniqid()).".".$img_ext;
                $img_group[] = $file_name;
                $img_mysql = implode(",",$img_group);
                move_uploaded_file($_FILES['img']['tmp_name'][$i] , "../../images/".$file_name);

            }
        }
    }
}


    $insert_services = $connect ->query("INSERT INTO services
    (name,price,duration,img,description,status)
    VALUES
    ('$name','$price','$duration','$img_mysql','$description','$status')");  

    if($insert_services){
        header("location:../../services.php?alert=services add successfully");
    }
 
}