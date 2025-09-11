<?php 

if($_SERVER['REQUEST_METHOD'] == "POST"){

    require "../connect.php";



    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $hire_date = $_POST['hire_date'];
    $salary = $_POST['salary'];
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
    

    $insert_staff = $connect->query("INSERT INTO staff
    (name,email,position,phone,hire_date,salary,img,status)
    VALUES
    ('$name','$email','$position','$phone','$hire_date','$salary','$img_mysql', '$status')");


if($insert_staff){
    header("location:../../staff.php?alert=staff add successfully");
}
}